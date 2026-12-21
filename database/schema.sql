CREATE DATABASE IF NOT EXISTS smart_shop;
USE smart_shop;

-- 1. SUPPLIER
CREATE TABLE supplier (
  supplier_id INT PRIMARY KEY AUTO_INCREMENT,
  supplier_name VARCHAR(100) NOT NULL,
  contact VARCHAR(50),
  address VARCHAR(200)
);

-- 2. PRODUCT
CREATE TABLE product (
  product_id INT PRIMARY KEY AUTO_INCREMENT,
  product_name VARCHAR(100) NOT NULL,
  category VARCHAR(50),
  price DECIMAL(10,2) NOT NULL,
  description VARCHAR(255),
  supplier_id INT,
  FOREIGN KEY (supplier_id) REFERENCES supplier(supplier_id)
);

-- 3. USER (branch_id link is added later, see step 6)
CREATE TABLE user (
  user_id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL,
  branch_id INT NULL
);

-- 4. BUSINESS
CREATE TABLE business (
  business_id INT PRIMARY KEY AUTO_INCREMENT,
  business_name VARCHAR(100) NOT NULL,
  address VARCHAR(200),
  contact VARCHAR(50),
  owner_id INT,
  FOREIGN KEY (owner_id) REFERENCES user(user_id)
);

-- 5. BRANCH
CREATE TABLE branch (
  branch_id INT PRIMARY KEY AUTO_INCREMENT,
  branch_name VARCHAR(100) NOT NULL,
  address VARCHAR(200),
  contact VARCHAR(50),
  business_id INT,
  FOREIGN KEY (business_id) REFERENCES business(business_id)
);

-- 6. Now link USER to BRANCH
ALTER TABLE user
  ADD FOREIGN KEY (branch_id) REFERENCES branch(branch_id);

-- 7. INVENTORY
CREATE TABLE inventory (
  inventory_id INT PRIMARY KEY AUTO_INCREMENT,
  branch_id INT NOT NULL,
  product_id INT NOT NULL,
  stock_quantity INT NOT NULL DEFAULT 0,
  FOREIGN KEY (branch_id) REFERENCES branch(branch_id),
  FOREIGN KEY (product_id) REFERENCES product(product_id)
);

-- 8. PURCHASE_REQUEST
CREATE TABLE purchase_request (
  request_id INT PRIMARY KEY AUTO_INCREMENT,
  employee_id INT NOT NULL,
  branch_id INT NOT NULL,
  request_date DATE,
  status VARCHAR(20) DEFAULT 'pending',
  approved_by INT NULL,
  FOREIGN KEY (employee_id) REFERENCES user(user_id),
  FOREIGN KEY (branch_id) REFERENCES branch(branch_id),
  FOREIGN KEY (approved_by) REFERENCES user(user_id)
);

-- 9. REQUEST_ITEM
CREATE TABLE request_item (
  request_item_id INT PRIMARY KEY AUTO_INCREMENT,
  request_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  FOREIGN KEY (request_id) REFERENCES purchase_request(request_id),
  FOREIGN KEY (product_id) REFERENCES product(product_id)
);

-- 10. SALES
CREATE TABLE sales (
  sale_id INT PRIMARY KEY AUTO_INCREMENT,
  branch_id INT NOT NULL,
  employee_id INT NOT NULL,
  sale_date DATE,
  total_amount DECIMAL(10,2),
  FOREIGN KEY (branch_id) REFERENCES branch(branch_id),
  FOREIGN KEY (employee_id) REFERENCES user(user_id)
);

-- 11. SALE_ITEM
CREATE TABLE sale_item (
  sale_item_id INT PRIMARY KEY AUTO_INCREMENT,
  sale_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (sale_id) REFERENCES sales(sale_id),
  FOREIGN KEY (product_id) REFERENCES product(product_id)
);

-- 12. ATTENDANCE
CREATE TABLE attendance (
  attendance_id INT PRIMARY KEY AUTO_INCREMENT,
  employee_id INT NOT NULL,
  branch_id INT NOT NULL,
  check_in DATETIME,
  check_out DATETIME,
  FOREIGN KEY (employee_id) REFERENCES user(user_id),
  FOREIGN KEY (branch_id) REFERENCES branch(branch_id)
);