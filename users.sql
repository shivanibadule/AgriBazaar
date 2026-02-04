CREATE TABLE orders (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    dealer_name VARCHAR(255) NOT NULL,  -- Stores hardcoded dealer name
    quantity BIGINT NOT NULL,
    cost BIGINT NOT NULL,
    contact VARCHAR(15) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
