<?php
// ============================================================
//  includes/auth.php — Funciones de autenticación
// ============================================================
require_once __DIR__ . '/../config/db.php';

session_start();

// ─── Registro ────────────────────────────────────────────────
function registrarUsuario(string $nombre, string $apellido, string $email, string $password): array {
    $db = getDB();

    // Verificar duplicado
    $st = $db->prepare('SELECT id FROM usuarios WHERE email = ?');
    $st->execute([$email]);
    if ($st->fetch()) {
        return ['ok' => false, 'msg' => 'Este correo ya está registrado.'];
    }

    // Validar contraseña mínima
    if (strlen($password) < 8) {
        return ['ok' => false, 'msg' => 'La contraseña debe tener al menos 8 caracteres.'];
    }

    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    // Color de avatar aleatorio para darle personalidad
    $colores = ['#4caf84','#378add','#d85a30','#d4537e','#7f77dd','#ba7517','#1d9e75'];
    $color   = $colores[array_rand($colores)];

    $st = $db->prepare(
        'INSERT INTO usuarios (nombre, apellido, email, password_hash, avatar_color)
         VALUES (?, ?, ?, ?, ?)'
    );
    $st->execute([$nombre, $apellido, $email, $hash, $color]);

    $uid = (int) $db->lastInsertId();
    logAcceso($uid, $email, 'registro');

    return ['ok' => true, 'msg' => '¡Cuenta creada! Bienvenid@ a BLOOM.'];
}

// ─── Login ───────────────────────────────────────────────────
function loginUsuario(string $email, string $password): array {
    $db = getDB();

    $st = $db->prepare('SELECT * FROM usuarios WHERE email = ? AND activo = 1');
    $st->execute([$email]);
    $user = $st->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        logAcceso(null, $email, 'login_fail');
        return ['ok' => false, 'msg' => 'Correo o contraseña incorrectos.'];
    }

    // Guardar en sesión
    $_SESSION['bloom_uid']    = $user['id'];
    $_SESSION['bloom_nombre'] = $user['nombre'];
    $_SESSION['bloom_email']  = $user['email'];
    $_SESSION['bloom_color']  = $user['avatar_color'];

    // Actualizar último login
    $db->prepare('UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?')
       ->execute([$user['id']]);

    logAcceso($user['id'], $email, 'login_ok');

    return [
        'ok'     => true,
        'nombre' => $user['nombre'],
        'email'  => $user['email'],
        'color'  => $user['avatar_color'],
    ];
}

// ─── Logout ──────────────────────────────────────────────────
function logoutUsuario(): void {
    if (isset($_SESSION['bloom_uid'])) {
        logAcceso($_SESSION['bloom_uid'], $_SESSION['bloom_email'], 'logout');
    }
    session_unset();
    session_destroy();
}

// ─── Verificar sesión ────────────────────────────────────────
function usuarioLogueado(): bool {
    return isset($_SESSION['bloom_uid']);
}

function getDatosUsuario(): array {
    return [
        'id'     => $_SESSION['bloom_uid']    ?? null,
        'nombre' => $_SESSION['bloom_nombre'] ?? '',
        'email'  => $_SESSION['bloom_email']  ?? '',
        'color'  => $_SESSION['bloom_color']  ?? '#4caf84',
    ];
}

// ─── Log de accesos ──────────────────────────────────────────
function logAcceso(?int $uid, string $email, string $tipo): void {
    try {
        $db = getDB();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $db->prepare(
            'INSERT INTO log_accesos (usuario_id, email_intento, tipo, ip) VALUES (?,?,?,?)'
        )->execute([$uid, $email, $tipo, $ip]);
    } catch (Throwable) { /* silencioso */ }
}
