-- ============================================================
-- Product Management System Database Schema
-- ============================================================

-- ------------------------------------------------------------
-- Table: products
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    id               INT             AUTO_INCREMENT PRIMARY KEY,
    image            VARCHAR(255)    DEFAULT NULL,
    name             VARCHAR(255)    NOT NULL,
    wholesale_price  DECIMAL(10, 2)  NOT NULL DEFAULT 0.00,
    selling_price    DECIMAL(10, 2)  NOT NULL DEFAULT 0.00,
    profit           DECIMAL(10, 2)  NOT NULL DEFAULT 0.00,
    created_at       TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_products_name ON products(name);
CREATE INDEX idx_products_created_at ON products(created_at);

-- ------------------------------------------------------------
-- Table: sales (monthly sales tracking)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS sales (
    id          INT             AUTO_INCREMENT PRIMARY KEY,
    product_id  INT             NOT NULL,
    quantity    INT             NOT NULL DEFAULT 1,
    sold_at     TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_sales_product_id ON sales(product_id);
CREATE INDEX idx_sales_sold_at ON sales(sold_at);

-- ------------------------------------------------------------
-- Table: users (authentication)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id        INT             AUTO_INCREMENT PRIMARY KEY,
    username  VARCHAR(100)    NOT NULL UNIQUE,
    password  VARCHAR(255)    NOT NULL,
    created_at TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin account (password: admin123)
INSERT IGNORE INTO users (username, password)
VALUES ('admin', '$2y$10$2iU0MFUBraqQCX3bBgUYI.IwzySMTIO6ArhQfrWZ5fG1WxR9ivzCa');
