-- Migração 001: criação da tabela de usuários.
-- Execute somente este arquivo em uma base db_farmacia_solidaria já existente.
-- Esta migração não apaga nem recria o banco e não altera as tabelas atuais.

USE db_farmacia_solidaria;

CREATE TABLE IF NOT EXISTS tbl_usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    usuario VARCHAR(60) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    perfil ENUM('administrador', 'cliente') NOT NULL DEFAULT 'cliente',
    ativo BOOLEAN NOT NULL DEFAULT TRUE,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
