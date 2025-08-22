-- CATEGORY
CREATE TABLE category (
    catid INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
);

-- ITEM
CREATE TABLE item (
    itemid INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    catid INT,
    quantity INT UNSIGNED DEFAULT 0,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (catid) REFERENCES category(catid)
);

-- CUSTOMER
CREATE TABLE customer (
    custid INT AUTO_INCREMENT PRIMARY KEY,
    password VARCHAR(255) NOT NULL
);

-- ADMIN
CREATE TABLE admin (
    adminID INT AUTO_INCREMENT PRIMARY KEY,
    password VARCHAR(255) NOT NULL
);

-- ORDERS (renamed from 'order')
CREATE TABLE orders (
    orderid INT AUTO_INCREMENT PRIMARY KEY,
    itemid INT NOT NULL,
    custid INT NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (itemid) REFERENCES item(itemid),
    FOREIGN KEY (custid) REFERENCES customer(custid)
);
