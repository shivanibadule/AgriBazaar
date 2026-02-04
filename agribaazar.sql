CREATE TABLE agribazaar (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    fname VARCHAR(255) NOT NULL,
    lname VARCHAR(255) NOT NULL,
    dealer VARCHAR(255) NOT NULL,
    quantity BIGINT NOT NULL,
    cost BIGINT NOT NULL,
    contact VARCHAR(15) NOT NULL,
    PRIMARY KEY (id)
);
