<?php
// ============================================================
//  config/db.php — Conexión a MySQL (XAMPP)
//  Ajusta usuario y contraseña si los cambiaste en XAMPP
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'bloom_db');
define('DB_USER', 'root');        // usuario por defecto de XAMPP
define('DB_PASS', '');            // contraseña vacía por defecto en XAMPP
define('DB_CHARSET', 'utf8mb4');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST, DB_NAME, DB_CHARSET
    );
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // En producción no expongas el mensaje real
        die(json_encode([
            'ok'  => false,
            'msg' => 'Error de conexión a la base de datos. Verifica que XAMPP esté activo y la BD exista.'
        ]));
    }
    return $pdo;
}
