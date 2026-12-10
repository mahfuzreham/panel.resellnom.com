-- ResellNom standalone billing foundation
-- Apply once to the platform-owned database after database/schema.sql.
-- MySQL 8+ / MariaDB 10.6+

CREATE TABLE IF NOT EXISTS catalog_products (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 product_group VARCHAR(80) NOT NULL,
 product_type ENUM('shared_hosting','reseller_hosting','vps','dedicated_server','ssl','other') NOT NULL DEFAULT 'other',
 name VARCHAR(190) NOT NULL,
 slug VARCHAR(190) NOT NULL UNIQUE,
 description TEXT NULL,
 setup_fee DECIMAL(18,2) NOT NULL DEFAULT 0.00,
 recurring_price DECIMAL(18,2) NOT NULL DEFAULT 0.00,
 currency CHAR(3) NOT NULL DEFAULT 'BDT',
 billing_cycle ENUM('one_time','monthly','quarterly','semi_annually','annually','biennially','triennially') NOT NULL DEFAULT 'monthly',
 billing_cycle_count SMALLINT UNSIGNED NOT NULL DEFAULT 1,
 stock_control TINYINT(1) NOT NULL DEFAULT 0,
 stock_quantity INT NULL,
 auto_provision TINYINT(1) NOT NULL DEFAULT 0,
 module_name VARCHAR(100) NULL,
 module_config_encrypted TEXT NULL,
 status ENUM('draft','active','hidden','retired') NOT NULL DEFAULT 'draft',
 sort_order INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_catalog_status_type(status,product_type),
 INDEX idx_catalog_group(product_group)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS hosting_servers (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 hostname VARCHAR(253) NOT NULL,
 ip_address VARCHAR(45) NULL,
 module_name VARCHAR(100) NOT NULL DEFAULT 'manual',
 credentials_encrypted TEXT NULL,
 max_accounts INT UNSIGNED NULL,
 current_accounts INT UNSIGNED NOT NULL DEFAULT 0,
 status ENUM('active','disabled','maintenance') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_hosting_servers_status(status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS service_orders (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 order_number VARCHAR(40) NOT NULL UNIQUE,
 status ENUM('pending','awaiting_payment','paid','provisioning','active','failed','cancelled') NOT NULL DEFAULT 'pending',
 subtotal DECIMAL(18,2) NOT NULL DEFAULT 0.00,
 tax_total DECIMAL(18,2) NOT NULL DEFAULT 0.00,
 total DECIMAL(18,2) NOT NULL DEFAULT 0.00,
 currency CHAR(3) NOT NULL DEFAULT 'BDT',
 notes TEXT NULL,
 idempotency_key VARCHAR(100) NULL UNIQUE,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_service_orders_user FOREIGN KEY(user_id) REFERENCES users(id),
 INDEX idx_service_orders_user_status(user_id,status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS service_order_items (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 order_id BIGINT UNSIGNED NOT NULL,
 product_id BIGINT UNSIGNED NOT NULL,
 description VARCHAR(255) NOT NULL,
 quantity INT UNSIGNED NOT NULL DEFAULT 1,
 unit_price DECIMAL(18,2) NOT NULL,
 setup_fee DECIMAL(18,2) NOT NULL DEFAULT 0.00,
 line_total DECIMAL(18,2) NOT NULL,
 billing_cycle VARCHAR(30) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_service_order_items_order FOREIGN KEY(order_id) REFERENCES service_orders(id) ON DELETE CASCADE,
 CONSTRAINT fk_service_order_items_product FOREIGN KEY(product_id) REFERENCES catalog_products(id),
 INDEX idx_service_order_items_product(product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS hosting_services (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 order_item_id BIGINT UNSIGNED NULL,
 product_id BIGINT UNSIGNED NOT NULL,
 server_id BIGINT UNSIGNED NULL,
 domain VARCHAR(253) NULL,
 username VARCHAR(100) NULL,
 credentials_encrypted TEXT NULL,
 status ENUM('pending','active','suspended','terminated','cancelled','provisioning','provision_failed') NOT NULL DEFAULT 'pending',
 amount DECIMAL(18,2) NOT NULL DEFAULT 0.00,
 currency CHAR(3) NOT NULL DEFAULT 'BDT',
 billing_cycle VARCHAR(30) NOT NULL,
 next_due_date DATE NULL,
 provisioned_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_hosting_services_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_hosting_services_product FOREIGN KEY(product_id) REFERENCES catalog_products(id),
 CONSTRAINT fk_hosting_services_server FOREIGN KEY(server_id) REFERENCES hosting_servers(id) ON DELETE SET NULL,
 CONSTRAINT fk_hosting_services_order_item FOREIGN KEY(order_item_id) REFERENCES service_order_items(id) ON DELETE SET NULL,
 INDEX idx_hosting_services_user_status(user_id,status),
 INDEX idx_hosting_services_due(status,next_due_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS billing_invoices (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 order_id BIGINT UNSIGNED NULL,
 invoice_number VARCHAR(40) NOT NULL UNIQUE,
 status ENUM('draft','unpaid','partially_paid','paid','overdue','cancelled','refunded') NOT NULL DEFAULT 'unpaid',
 issue_date DATE NOT NULL,
 due_date DATE NOT NULL,
 subtotal DECIMAL(18,2) NOT NULL DEFAULT 0.00,
 tax_total DECIMAL(18,2) NOT NULL DEFAULT 0.00,
 total DECIMAL(18,2) NOT NULL DEFAULT 0.00,
 paid_total DECIMAL(18,2) NOT NULL DEFAULT 0.00,
 currency CHAR(3) NOT NULL DEFAULT 'BDT',
 notes TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_billing_invoices_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_billing_invoices_order FOREIGN KEY(order_id) REFERENCES service_orders(id) ON DELETE SET NULL,
 INDEX idx_billing_invoices_user_status(user_id,status),
 INDEX idx_billing_invoices_due(status,due_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS billing_invoice_items (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 invoice_id BIGINT UNSIGNED NOT NULL,
 service_id BIGINT UNSIGNED NULL,
 description VARCHAR(255) NOT NULL,
 quantity INT UNSIGNED NOT NULL DEFAULT 1,
 unit_price DECIMAL(18,2) NOT NULL,
 line_total DECIMAL(18,2) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_billing_invoice_items_invoice FOREIGN KEY(invoice_id) REFERENCES billing_invoices(id) ON DELETE CASCADE,
 CONSTRAINT fk_billing_invoice_items_service FOREIGN KEY(service_id) REFERENCES hosting_services(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS billing_transactions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 invoice_id BIGINT UNSIGNED NULL,
 payment_method_id BIGINT UNSIGNED NULL,
 transaction_id VARCHAR(190) NULL,
 amount DECIMAL(18,2) NOT NULL,
 currency CHAR(3) NOT NULL DEFAULT 'BDT',
 status ENUM('pending','completed','failed','refunded') NOT NULL DEFAULT 'pending',
 source ENUM('manual','gateway','admin_credit','refund') NOT NULL DEFAULT 'manual',
 gateway_reference VARCHAR(190) NULL,
 verified_by BIGINT UNSIGNED NULL,
 verified_at DATETIME NULL,
 notes TEXT NULL,
 idempotency_key VARCHAR(100) NULL UNIQUE,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_billing_transactions_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_billing_transactions_invoice FOREIGN KEY(invoice_id) REFERENCES billing_invoices(id) ON DELETE SET NULL,
 CONSTRAINT fk_billing_transactions_verifier FOREIGN KEY(verified_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX idx_billing_transactions_user_status(user_id,status),
 INDEX idx_billing_transactions_invoice(invoice_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payment_methods (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 adapter VARCHAR(100) NOT NULL DEFAULT 'manual',
 instructions TEXT NULL,
 credentials_encrypted TEXT NULL,
 currencies_json JSON NULL,
 status ENUM('active','disabled') NOT NULL DEFAULT 'disabled',
 sort_order INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS smtp_profiles (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 host VARCHAR(190) NOT NULL,
 port SMALLINT UNSIGNED NOT NULL DEFAULT 587,
 encryption ENUM('none','ssl','tls') NOT NULL DEFAULT 'tls',
 username VARCHAR(190) NULL,
 password_encrypted TEXT NULL,
 from_email VARCHAR(190) NOT NULL,
 from_name VARCHAR(150) NOT NULL,
 is_default TINYINT(1) NOT NULL DEFAULT 0,
 status ENUM('active','disabled') NOT NULL DEFAULT 'disabled',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS platform_settings (
 setting_key VARCHAR(120) PRIMARY KEY,
 setting_value TEXT NULL,
 is_secret TINYINT(1) NOT NULL DEFAULT 0,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
