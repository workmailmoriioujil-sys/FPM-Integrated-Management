CREATE DATABASE IF NOT EXISTS fpm_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fpm_management;
CREATE TABLE IF NOT EXISTS outlets (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 outlet_type ENUM('cafe','warkop','carwash') NOT NULL DEFAULT 'cafe',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS categories (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 transaction_type ENUM('income','expense') NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_category_type (name, transaction_type)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS transactions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 outlet_id INT UNSIGNED NOT NULL,
 category_id INT UNSIGNED NOT NULL,
 transaction_type ENUM('income','expense') NOT NULL,
 transaction_date DATE NOT NULL,
 description VARCHAR(255) NOT NULL,
 amount DECIMAL(15,2) NOT NULL,
 payment_method ENUM('cash','qris','transfer','other') NOT NULL DEFAULT 'cash',
 notes TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_transactions_outlet FOREIGN KEY (outlet_id) REFERENCES outlets(id),
 CONSTRAINT fk_transactions_category FOREIGN KEY (category_id) REFERENCES categories(id),
 INDEX idx_transaction_date (transaction_date),
 INDEX idx_transaction_outlet_date (outlet_id, transaction_date)
) ENGINE=InnoDB;
INSERT IGNORE INTO outlets (name,outlet_type) VALUES
('Dhaf Coffee Kalimalang','cafe'),('Dhaf Coffee 2','cafe'),('Warkop','warkop'),('Carwash','carwash');
INSERT IGNORE INTO categories (name,transaction_type) VALUES
('Penjualan makanan','income'),('Penjualan minuman','income'),('Penjualan lainnya','income'),
('HPP','expense'),('Beban operasional','expense'),('Gaji dan upah','expense'),
('Perawatan dan perbaikan','expense'),('Pengeluaran lainnya','expense');