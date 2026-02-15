-- Create database
CREATE DATABASE IF NOT EXISTS sql_functions_demo;
USE sql_functions_demo;

-- Create employees table
CREATE TABLE employees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    email VARCHAR(100),
    department VARCHAR(50),
    salary DECIMAL(10,2),
    hire_date DATE,
    birth_date DATE,
    phone VARCHAR(20),
    address TEXT,
    bonus DECIMAL(10,2),
    commission_rate DECIMAL(5,2)
);

-- Create products table for numeric functions
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(100),
    category VARCHAR(50),
    price DECIMAL(10,2),
    stock_quantity INT,
    weight DECIMAL(10,2),
    discount_rate DECIMAL(5,2),
    rating DECIMAL(3,2),
    created_at DATE
);

-- Create orders table for date functions
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_date DATETIME,
    customer_name VARCHAR(100),
    total_amount DECIMAL(10,2),
    status VARCHAR(20),
    shipped_date DATE,
    estimated_delivery DATE
);

-- Insert sample data into employees
INSERT INTO employees (first_name, last_name, email, department, salary, hire_date, birth_date, phone, address, bonus, commission_rate) VALUES
('John', 'Smith', 'john.smith@company.com', 'Sales', 55000.00, '2020-03-15', '1990-05-20', '555-0101', '123 Main St, New York, NY', 5000.00, 5.50),
('Sarah', 'Johnson', 'sarah.j@company.com', 'Marketing', 62000.00, '2019-07-22', '1988-11-30', '555-0102', '456 Oak Ave, Boston, MA', 4500.00, 4.75),
('Michael', 'Brown', 'michael.b@company.com', 'IT', 75000.00, '2021-01-10', '1992-03-12', '555-0103', '789 Pine Rd, Chicago, IL', 6000.00, 6.00),
('Emily', 'Davis', 'emily.d@company.com', 'HR', 48000.00, '2022-05-05', '1995-08-25', '555-0104', '321 Elm St, Seattle, WA', 3500.00, 3.25),
('Robert', 'Wilson', 'robert.w@company.com', 'Sales', 60000.00, '2020-11-30', '1987-02-14', '555-0105', '654 Maple Dr, Los Angeles, CA', 5200.00, 5.25),
('Jennifer', 'Taylor', 'jennifer.t@company.com', 'IT', 72000.00, '2021-06-18', '1993-07-08', '555-0106', '987 Birch Ln, Houston, TX', 5800.00, 5.75),
('David', 'Miller', 'david.m@company.com', 'Marketing', 58000.00, '2022-02-28', '1994-12-01', '555-0107', '147 Cedar St, Miami, FL', 4200.00, 4.50),
('Lisa', 'Anderson', 'lisa.a@company.com', 'HR', 52000.00, '2021-09-12', '1991-09-17', '555-0108', '258 Willow Way, Phoenix, AZ', 3800.00, 3.75),
('William', 'Thomas', 'william.t@company.com', 'IT', 80000.00, '2018-04-25', '1985-06-22', '555-0109', '369 Aspen Blvd, Dallas, TX', 7000.00, 7.00),
('Amanda', 'Jackson', 'amanda.j@company.com', 'Sales', 57000.00, '2022-03-10', '1996-01-15', '555-0110', '741 Spruce Ct, Atlanta, GA', 4800.00, 5.00);

-- Insert sample data into products
INSERT INTO products (product_name, category, price, stock_quantity, weight, discount_rate, rating, created_at) VALUES
('Laptop Pro', 'Electronics', 1299.99, 50, 2.5, 10.00, 4.5, '2023-01-15'),
('Wireless Mouse', 'Electronics', 29.99, 200, 0.2, 5.00, 4.2, '2023-02-20'),
('Office Chair', 'Furniture', 199.99, 30, 15.0, 15.00, 4.7, '2023-03-10'),
('Desk Lamp', 'Home Goods', 39.99, 150, 1.5, 0.00, 4.0, '2023-04-05'),
('Notebook Set', 'Stationery', 19.99, 500, 0.8, 20.00, 4.8, '2023-05-22'),
('Coffee Maker', 'Appliances', 89.99, 75, 3.2, 12.50, 4.3, '2023-06-18'),
('Backpack', 'Accessories', 49.99, 120, 1.0, 8.00, 4.6, '2023-07-30'),
('Water Bottle', 'Sports', 24.99, 300, 0.5, 0.00, 4.4, '2023-08-12'),
('Headphones', 'Electronics', 79.99, 100, 0.3, 7.50, 4.1, '2023-09-25'),
('Monitor 24"', 'Electronics', 249.99, 40, 4.0, 5.00, 4.9, '2023-10-08');

-- Insert sample data into orders
INSERT INTO orders (order_date, customer_name, total_amount, status, shipped_date, estimated_delivery) VALUES
('2024-01-15 10:30:00', 'John Doe', 299.97, 'Delivered', '2024-01-16', '2024-01-18'),
('2024-02-20 14:45:00', 'Jane Smith', 1299.99, 'Shipped', '2024-02-21', '2024-02-24'),
('2024-03-05 09:15:00', 'Bob Johnson', 89.99, 'Processing', NULL, '2024-03-12'),
('2024-03-10 16:20:00', 'Alice Brown', 199.99, 'Delivered', '2024-03-11', '2024-03-13'),
('2024-03-12 11:00:00', 'Charlie Wilson', 69.98, 'Shipped', '2024-03-13', '2024-03-15'),
('2024-03-14 13:30:00', 'Diana Miller', 319.99, 'Processing', NULL, '2024-03-19'),
('2024-03-15 08:45:00', 'Edward Davis', 49.99, 'Delivered', '2024-03-16', '2024-03-18'),
('2024-03-16 15:10:00', 'Fiona Taylor', 179.97, 'Shipped', '2024-03-17', '2024-03-20'),
('2024-03-17 12:00:00', 'George Anderson', 249.99, 'Processing', NULL, '2024-03-22'),
('2024-03-18 17:30:00', 'Helen Thomas', 39.99, 'Delivered', '2024-03-19', '2024-03-21');