-- =========================================================
-- BudgetBuddy - MySQL schema (multi-user, ternormalisasi)
-- Butuh MySQL 8.0.16+ / MariaDB 10.2.1+ (untuk CHECK)
-- =========================================================

-- CREATE DATABASE IF NOT EXISTS budget_buddy
--     CHARACTER SET utf8mb4
--     COLLATE utf8mb4_unicode_ci;

-- USE budget_buddy;

-- ---------------------------------------------------------
-- Table 1: users
-- ---------------------------------------------------------
CREATE TABLE users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username      VARCHAR(50)  NOT NULL,
    email         VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,  -- hasil password_hash() PHP
    token_version INT UNSIGNED NOT NULL DEFAULT 1,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table 2: category (milik user)
-- ---------------------------------------------------------
CREATE TABLE category (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id  INT UNSIGNED NOT NULL,
    category VARCHAR(50)  NOT NULL,
    type     ENUM('income', 'expense') NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_category_user_name_type (user_id, category, type),
    -- dipakai sebagai target foreign key gabungan dari transactions
    UNIQUE KEY uq_category_id_user (id, user_id),
    CONSTRAINT fk_category_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table 3: wallet (milik user)
-- ---------------------------------------------------------
CREATE TABLE wallet (
    id      INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED  NOT NULL,
    wallet  VARCHAR(50)   NOT NULL,
    balance DECIMAL(15,2) NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    UNIQUE KEY uq_wallet_user_name (user_id, wallet),
    -- dipakai sebagai target foreign key gabungan dari transactions
    UNIQUE KEY uq_wallet_id_user (id, user_id),
    CONSTRAINT fk_wallet_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table 4: transactions
-- Kolom `type` sengaja dihapus: tipe transaksi diambil dari
-- category.type (lihat view v_transactions di bawah).
-- ---------------------------------------------------------
CREATE TABLE transactions (
    id                INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    user_id           INT UNSIGNED  NOT NULL,
    amount            DECIMAL(15,2) NOT NULL,
    transactions_date DATE          NOT NULL,
    category_id       INT UNSIGNED  NOT NULL,
    wallet_id         INT UNSIGNED  NOT NULL,
    note              VARCHAR(255)  DEFAULT NULL,
    created_at        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    image_path        VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (id),
    KEY idx_transactions_user_date (user_id, transactions_date),
    KEY idx_transactions_category (category_id, user_id),
    KEY idx_transactions_wallet (wallet_id, user_id),
    CONSTRAINT chk_transactions_amount CHECK (amount > 0),
    CONSTRAINT fk_transactions_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    -- foreign key gabungan: kategori & wallet WAJIB milik user yang sama
    CONSTRAINT fk_transactions_category
        FOREIGN KEY (category_id, user_id) REFERENCES category (id, user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_transactions_wallet
        FOREIGN KEY (wallet_id, user_id) REFERENCES wallet (id, user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- View: transaksi lengkap dengan type, nama kategori, nama wallet
-- ---------------------------------------------------------
CREATE VIEW v_transactions AS
SELECT
    t.id,
    t.user_id,
    t.category_id,
    t.wallet_id,
    c.type,
    t.amount,
    t.transactions_date,
    c.category,
    w.wallet,
    t.note,
    t.created_at
FROM transactions t
JOIN category c ON c.id = t.category_id
JOIN wallet   w ON w.id = t.wallet_id;

-- =========================================================
-- Contoh pemakaian
-- =========================================================

-- Total saldo user 1 (income - expense)
-- SELECT COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END), 0) AS saldo
-- FROM v_transactions
-- WHERE user_id = 1;

-- Saldo per wallet milik user 1
-- SELECT wallet,
--        SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END) AS saldo
-- FROM v_transactions
-- WHERE user_id = 1
-- GROUP BY wallet;

-- =========================================================
-- Data awal per user (jalankan dari PHP saat user baru register,
-- ganti 1 dengan id user baru, misal pakai lastInsertId())
-- =========================================================
-- INSERT INTO wallet (user_id, wallet) VALUES
--     (1, 'Cash'), (1, 'Bank'), (1, 'E-Wallet');
--
-- INSERT INTO category (user_id, category, type) VALUES
--     (1, 'Gaji',      'income'),
--     (1, 'Bonus',     'income'),
--     (1, 'Lainnya',   'income'),
--     (1, 'Makanan',   'expense'),
--     (1, 'Transport', 'expense'),
--     (1, 'Tagihan',   'expense'),
--     (1, 'Hiburan',   'expense'),
--     (1, 'Lainnya',   'expense');