-- ===========================================
-- SCHEMA: Sistema de Cifrado con Token
-- ===========================================

CREATE DATABASE IF NOT EXISTS cifrado_token
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE cifrado_token;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabla de textos cifrados
CREATE TABLE IF NOT EXISTS textos_cifrados (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id      INT NOT NULL,
    texto_original  TEXT NOT NULL,
    texto_cifrado   TEXT NOT NULL,
    token           VARCHAR(64) NOT NULL UNIQUE,
    iv              VARCHAR(64) NOT NULL,
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabla de historial de intentos de descifrado
CREATE TABLE IF NOT EXISTS historial_descifrado (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id          INT NOT NULL,
    token_usado         VARCHAR(64) NOT NULL,
    texto_original      TEXT,
    descifrado_exitoso  TINYINT(1) DEFAULT 0,
    fecha_intento       DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;
