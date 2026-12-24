ALTER TABLE shopping_cart
    ADD UNIQUE KEY uq_cart_product (id_users, id_product),
    ADD CONSTRAINT chk_cart_count CHECK (count BETWEEN 1 AND 99);

ALTER TABLE orders
    ADD COLUMN delivery ENUM('pickup','courier') NOT NULL DEFAULT 'pickup',
    ADD COLUMN payment ENUM('cash','card') NOT NULL DEFAULT 'cash',
    MODIFY order_status VARCHAR(50) NOT NULL DEFAULT 'new',
    ADD CONSTRAINT chk_order_status CHECK (order_status IN ('new','processing','completed','cancelled')),
    ADD INDEX idx_order_owner (id_users, id_order),
    ADD INDEX idx_order_status (order_status, id_order);

CREATE TABLE order_items (
    id_order INT NOT NULL,
    id_product INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    quantity INT NOT NULL CHECK (quantity BETWEEN 1 AND 99),
    unit_price DECIMAL(10,2) NOT NULL CHECK (unit_price > 0),
    PRIMARY KEY (id_order, id_product),
    FOREIGN KEY (id_order) REFERENCES orders(id_order),
    FOREIGN KEY (id_product) REFERENCES products(id_product)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
