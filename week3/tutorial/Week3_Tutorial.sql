
-- WEEK 3 ADVANCED DATABASE TUTORIAL
-- Student Learning Resource (Database Exercises)
-- EXERCISE 1: CREATE TABLES

CREATE TABLE TutorialCustomers (
    CustomerID INT AUTO_INCREMENT PRIMARY KEY,
    CustomerName VARCHAR(100),
    CustomerCity VARCHAR(100)
);

CREATE TABLE TutorialCustomerPhones (
    PhoneID INT AUTO_INCREMENT PRIMARY KEY,
    CustomerID INT,
    PhoneNumber VARCHAR(20),
    FOREIGN KEY (CustomerID)
        REFERENCES TutorialCustomers(CustomerID)
);

CREATE TABLE TutorialProducts (
    ProductID INT AUTO_INCREMENT PRIMARY KEY,
    ProductName VARCHAR(100),
    Price DECIMAL(10,2)
);

CREATE TABLE TutorialOrders (
    OrderID INT PRIMARY KEY,
    CustomerID INT,
    ProductID INT,
    FOREIGN KEY (CustomerID)
        REFERENCES TutorialCustomers(CustomerID),
    FOREIGN KEY (ProductID)
        REFERENCES TutorialProducts(ProductID)
);


-- EXERCISE 2: INSERT DATA

INSERT INTO TutorialCustomers (CustomerName, CustomerCity)
VALUES
('Sunita Rai', 'Kathmandu'),
('Rajan Thapa', 'Pokhara'),
('Anisha Gurung', 'Kathmandu');

INSERT INTO TutorialCustomerPhones (CustomerID, PhoneNumber)
VALUES
(1, '9841000001'),
(1, '9841000009'),
(2, '9862000002');

INSERT INTO TutorialProducts (ProductName, Price)
VALUES
('Wireless Mouse', 850),
('USB-C Cable', 350);

INSERT INTO TutorialOrders (OrderID, CustomerID, ProductID)
VALUES
(101, 1, 1),
(102, 1, 2),
(103, 2, 1);


-- EXERCISE 3: VIEW TABLE DATA

SELECT * FROM TutorialCustomers;
SELECT * FROM TutorialCustomerPhones;
SELECT * FROM TutorialProducts;
SELECT * FROM TutorialOrders;


-- EXERCISE 4: INNER JOIN

SELECT
    TutorialCustomers.CustomerName,
    TutorialOrders.OrderID,
    TutorialProducts.ProductName,
    TutorialProducts.Price
FROM TutorialCustomers
INNER JOIN TutorialOrders
    ON TutorialCustomers.CustomerID = TutorialOrders.CustomerID
INNER JOIN TutorialProducts
    ON TutorialOrders.ProductID = TutorialProducts.ProductID;


-- EXERCISE 5: LEFT JOIN

SELECT
    TutorialCustomers.CustomerName,
    TutorialCustomers.CustomerCity,
    TutorialOrders.OrderID
FROM TutorialCustomers
LEFT JOIN TutorialOrders
    ON TutorialCustomers.CustomerID = TutorialOrders.CustomerID;


-- EXERCISE 6: CREATE VIEW

CREATE VIEW TutorialKathmanduOrders AS
SELECT
    TutorialCustomers.CustomerName,
    TutorialCustomers.CustomerCity,
    TutorialOrders.OrderID,
    TutorialProducts.ProductName,
    TutorialProducts.Price
FROM TutorialCustomers
INNER JOIN TutorialOrders
    ON TutorialCustomers.CustomerID = TutorialOrders.CustomerID
INNER JOIN TutorialProducts
    ON TutorialOrders.ProductID = TutorialProducts.ProductID
WHERE TutorialCustomers.CustomerCity = 'Kathmandu';

-- SELECT FROM VIEW
SELECT * FROM TutorialKathmanduOrders;


-- EXERCISE 7: AGGREGATE FUNCTIONS

-- COUNT
SELECT COUNT(*) AS TotalOrders
FROM TutorialOrders;

-- SUM
SELECT SUM(TutorialProducts.Price) AS TotalSales
FROM TutorialOrders
INNER JOIN TutorialProducts
    ON TutorialOrders.ProductID = TutorialProducts.ProductID;

-- AVG
SELECT AVG(Price) AS AveragePrice
FROM TutorialProducts;

-- MAX
SELECT MAX(Price) AS HighestPrice
FROM TutorialProducts;

-- MIN
SELECT MIN(Price) AS LowestPrice
FROM TutorialProducts;

-- GROUP BY
SELECT
    TutorialCustomers.CustomerName,
    COUNT(TutorialOrders.OrderID) AS TotalOrders
FROM TutorialCustomers
LEFT JOIN TutorialOrders
    ON TutorialCustomers.CustomerID = TutorialOrders.CustomerID
GROUP BY
    TutorialCustomers.CustomerID,
    TutorialCustomers.CustomerName;


-- EXERCISE 8: QUERY WITHOUT CTE

SELECT ProductName, Price
FROM TutorialProducts
WHERE Price > (
    SELECT AVG(Price)
    FROM TutorialProducts
);


-- EXERCISE 8: QUERY WITH CTE

WITH AveragePrice AS (
    SELECT AVG(Price) AS AvgPrice
    FROM TutorialProducts
)
SELECT
    TutorialProducts.ProductName,
    TutorialProducts.Price
FROM TutorialProducts
CROSS JOIN AveragePrice
WHERE TutorialProducts.Price > AveragePrice.AvgPrice;
