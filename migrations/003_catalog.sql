ALTER TABLE products
    ADD COLUMN archived_at DATETIME DEFAULT NULL,
    ADD CONSTRAINT chk_product_price CHECK (price > 0),
    ADD INDEX idx_catalog (archived_at, id_category, id_product);
