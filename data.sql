-- =========================================================
-- BudgetBuddy - MySQL schema
-- =========================================================

CREATE DATABASE IF NOT EXISTS budget_buddy
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE budget_buddy;

-- ---------------------------------------------------------
-- Table 1: users
-- ---------------------------------------------------------
CREATE TABLE users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username      VARCHAR(50)  NOT NULL,
    email         VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,  -- hasil password_hash() PHP
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table 2: category
-- ---------------------------------------------------------
CREATE TABLE category (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    category VARCHAR(50)  NOT NULL,
    type     ENUM('income', 'expense') NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_category_name_type (category, type)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table 3: wallet
-- ---------------------------------------------------------
CREATE TABLE wallet (
    id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    wallet VARCHAR(50)  NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_wallet_name (wallet)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table 4: transactions
-- ---------------------------------------------------------
CREATE TABLE transactions (
    id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    type              ENUM('income', 'expense') NOT NULL,
    amount            DECIMAL(15,2) NOT NULL,
    transactions_date DATE          NOT NULL,
    category_id       INT UNSIGNED  NOT NULL,
    wallet_id         INT UNSIGNED  NOT NULL,
    note              VARCHAR(255)  DEFAULT NULL,
    created_at        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_transactions_date (transactions_date),
    KEY idx_transactions_category (category_id),
    KEY idx_transactions_wallet (wallet_id),
    CONSTRAINT chk_transactions_amount CHECK (amount > 0),
    CONSTRAINT fk_transactions_category
        FOREIGN KEY (category_id) REFERENCES category (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_transactions_wallet
        FOREIGN KEY (wallet_id) REFERENCES wallet (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =========================================================
-- Data awal (opsional, hapus bagian ini kalau tidak perlu)
-- =========================================================
INSERT INTO wallet (wallet) VALUES
    ('GoPay'),
    ('Tunai'),
    ('BRI');

INSERT INTO category (category, type) VALUES
    ('Gaji',      'income'),
    ('Bonus',     'income'),
    ('Lainnya',   'income'),
    ('Makanan',   'expense'),
    ('Transport', 'expense'),
    ('Tagihan',   'expense'),
    ('Hiburan',   'expense'),
    ('Lainnya',   'expense');