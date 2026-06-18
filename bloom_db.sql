-- ============================================================
--  BLOOM — Base de datos
--  Importar en phpMyAdmin o ejecutar en MySQL de XAMPP
-- ============================================================

CREATE DATABASE IF NOT EXISTS bloom_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bloom_db;

-- ─── Tabla de usuarios ───────────────────────────────────────
CREATE TABLE IF NOT EXISTS usuarios (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre        VARCHAR(100)        NOT NULL,
  apellido      VARCHAR(100)        NOT NULL,
  email         VARCHAR(180)        NOT NULL UNIQUE,
  password_hash VARCHAR(255)        NOT NULL,
  avatar_color  VARCHAR(7)          NOT NULL DEFAULT '#4caf84',
  activo        TINYINT(1)          NOT NULL DEFAULT 1,
  creado_en     DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ultimo_login  DATETIME                     DEFAULT NULL
) ENGINE=InnoDB;

-- ─── Tabla de sesiones activas ───────────────────────────────
CREATE TABLE IF NOT EXISTS sesiones (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuario_id    INT UNSIGNED        NOT NULL,
  token         VARCHAR(128)        NOT NULL UNIQUE,
  ip            VARCHAR(45)                  DEFAULT NULL,
  user_agent    TEXT                         DEFAULT NULL,
  creado_en     DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
  expira_en     DATETIME            NOT NULL,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─── Tabla de log de accesos ─────────────────────────────────
CREATE TABLE IF NOT EXISTS log_accesos (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuario_id    INT UNSIGNED                 DEFAULT NULL,
  email_intento VARCHAR(180)                 DEFAULT NULL,
  tipo          ENUM('login_ok','login_fail','logout','registro') NOT NULL,
  ip            VARCHAR(45)                  DEFAULT NULL,
  fecha         DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─── Usuario de prueba ───────────────────────────────────────
-- Contraseña: bloom2024
INSERT INTO usuarios (nombre, apellido, email, password_hash, avatar_color)
VALUES (
  'Mari',
  'BLOOM',
  'mari@bloom.com',
  '$2y$12$GvY3y5HlK8z1k6d8z3X4uu0A2QW9bSKNv6KXl5Xu5zAj7mRpT8V/S',
  '#4caf84'
);
