USE smart_shop;

-- Suppliers
INSERT INTO supplier (supplier_name, contact, address) VALUES
('Fresh Foods Ltd', '01700000001', 'Supplier Road 1'),
('CleanCo', '01700000002', 'Supplier Road 2');

-- Products
INSERT INTO product (product_name, category, price, description, supplier_id) VALUES
('Rice 5kg', 'Grocery', 350.00, 'Premium rice', 1),
('Cooking Oil 1L', 'Grocery', 180.00, 'Soybean oil', 1),
('Soap', 'Cleaning', 40.00, 'Bath soap', 2),
('Detergent', 'Cleaning', 120.00, 'Washing powder', 2);

-- Users (branch_id added after branches exist)
INSERT INTO user (name, email, password, role) VALUES
('Rahim', 'rahim@mail.com', 'pass123', 'owner'),
('Karim', 'karim@mail.com', 'pass123', 'employee'),
('Sumi', 'sumi@mail.com', 'pass123', 'employee'),
('Nila', 'nila@mail.com', 'pass123', 'employee');

-- Business and branches
INSERT INTO business (business_name, address, contact, owner_id) VALUES
('Rahman Mart', 'Main Office Road', '01800000000', 1);

INSERT INTO branch (branch_name, address, contact, business_id) VALUES
('Branch 1', 'Branch Road 1', '01900000001', 1),
('Branch 2', 'Branch Road 2', '01900000002', 1);

-- Now assign users to branches
UPDATE user SET branch_id = 1 WHERE user_id IN (2, 3);
UPDATE user SET branch_id = 2 WHERE user_id = 4;

-- Inventory
INSERT INTO inventory (branch_id, product_id, stock_quantity) VALUES
(1, 1, 50), (1, 2, 30), (1, 3, 100), (2, 1, 20), (2, 4, 40);

-- Purchase requests
INSERT INTO purchase_request (employee_id, branch_id, request_date, status, approved_by) VALUES
(3, 1, '2026-12-10', 'approved', 1),
(4, 2, '2026-12-15', 'pending', NULL);

INSERT INTO request_item (request_id, product_id, quantity) VALUES
(1, 1, 20), (1, 2, 10), (2, 4, 15);

-- Sales
INSERT INTO sales (branch_id, employee_id, sale_date, total_amount) VALUES
(1, 3, '2026-12-18', 880.00),
(2, 4, '2026-12-19', 240.00);

INSERT INTO sale_item (sale_id, product_id, quantity, unit_price) VALUES
(1, 1, 2, 350.00), (1, 2, 1, 180.00), (2, 4, 2, 120.00);

-- Attendance
INSERT INTO attendance (employee_id, branch_id, check_in, check_out) VALUES
(3, 1, '2026-12-18 09:00:00', '2026-12-18 17:00:00'),
(4, 2, '2026-12-19 09:15:00', '2026-12-19 17:05:00');