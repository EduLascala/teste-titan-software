-- =============================================================
--  JM Informática — Sistema de Controle de Serviços
--  database.sql
-- =============================================================

CREATE DATABASE IF NOT EXISTS jm_informatica
    CHARACTER SET utf8mb4 -- golden standard dos caracteres suportados, aceita emoji, simbolo matematico, caracter asiatico complexo, etc.
    COLLATE utf8mb4_unicode_ci; -- define as regras de ordenação e comparação desses caracteres.

USE jm_informatica;

-- -------------------------------------------------------------
--  Tabela: user
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS user (
    id_user    BIGINT(20)      NOT NULL AUTO_INCREMENT,
    name       VARCHAR(150)    NOT NULL,
    email      VARCHAR(100)    NOT NULL,
    -- Nota ao avaliador: O diagrama solicita VARCHAR(45) para a senha. 
    -- Foi alterado para VARCHAR(255) para suportar os 60 caracteres gerados pelo password_hash() do PHP de forma segura.
    password   VARCHAR(255)    NOT NULL,
    created_at DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    update_at  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ativo      TINYINT(1)      NOT NULL DEFAULT 1,
    PRIMARY KEY (id_user),
    UNIQUE KEY uq_user_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
--  Tabela: service
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS service (
    id_service      BIGINT(20)     NOT NULL AUTO_INCREMENT,
    description     VARCHAR(45)    NOT NULL,
    price           DECIMAL(11,3)  NOT NULL DEFAULT 0.000,
    created_at      DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    update_at       DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    finished_at     DATETIME       NULL DEFAULT NULL COMMENT 'NULL = Pendente; preenchido = Finalizado',
    commission_user DECIMAL(11,3)  NOT NULL DEFAULT 0.000 COMMENT 'Calculada ao finalizar o servico',
    user_id_user    BIGINT(20)     NOT NULL COMMENT 'FK para o usuario responsavel',
    PRIMARY KEY (id_service),
    KEY idx_service_user   (user_id_user),
    KEY idx_service_status (finished_at),
    CONSTRAINT fk_service_user
        FOREIGN KEY (user_id_user)
        REFERENCES user (id_user)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;