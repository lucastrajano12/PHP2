-- =============================================================
-- EXERCÍCIO DA NOITE — CADASTRO DE PRODUTOS
-- Script do banco de dados (MySQL 8 / MariaDB - XAMPP)
-- Execute antes de abrir cadastro_produto.php
-- =============================================================

CREATE DATABASE IF NOT EXISTS loja
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE loja;

CREATE TABLE IF NOT EXISTS produtos (
    id         INT           NOT NULL AUTO_INCREMENT,  -- gerado pelo banco
    nome       VARCHAR(100)  NOT NULL,
    categoria  VARCHAR(60)   NOT NULL,
    preco      DECIMAL(10,2) NOT NULL,
    quantidade INT           NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE = InnoDB;

-- Conferência dos produtos cadastrados pela página
-- SELECT * FROM produtos ORDER BY id DESC;
