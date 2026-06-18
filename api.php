<?php
// ============================================================
//  api.php — Endpoint AJAX (login / registro / logout)
// ============================================================
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/includes/auth.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    // ── Registro ─────────────────────────────────────────────
    case 'registro':
        $nombre   = trim($_POST['nombre']   ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $email    = strtolower(trim($_POST['email']    ?? ''));
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm']  ?? '';

        if (!$nombre || !$apellido || !$email || !$password) {
            echo json_encode(['ok' => false, 'msg' => 'Todos los campos son obligatorios.']);
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['ok' => false, 'msg' => 'El correo no tiene un formato válido.']);
            exit;
        }
        if ($password !== $confirm) {
            echo json_encode(['ok' => false, 'msg' => 'Las contraseñas no coinciden.']);
            exit;
        }
        echo json_encode(registrarUsuario($nombre, $apellido, $email, $password));
        break;

    // ── Login ────────────────────────────────────────────────
    case 'login':
        $email    = strtolower(trim($_POST['email']    ?? ''));
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            echo json_encode(['ok' => false, 'msg' => 'Completa todos los campos.']);
            exit;
        }
        echo json_encode(loginUsuario($email, $password));
        break;

    // ── Logout ───────────────────────────────────────────────
    case 'logout':
        logoutUsuario();
        echo json_encode(['ok' => true]);
        break;

    // ── Verificar sesión activa ───────────────────────────────
    case 'check':
        echo json_encode([
            'ok'      => usuarioLogueado(),
            'usuario' => usuarioLogueado() ? getDatosUsuario() : null,
        ]);
        break;

    default:
        http_response_code(400);
        echo json_encode(['ok' => false, 'msg' => 'Acción no válida.']);
}
