-- CREATION:

CREATE TABLE Products( ProductID INT (10) PRIMARY KEY, ProductName VARCHAR(255) NOT NULL, Price DECIMAL(10,2) NOT NULL );

ALTER TABLE Products
MODIFY COLUMN ProductID VARCHAR(10);

CREATE TABLE Customers(
    CustomerID VARCHAR(10) PRIMARY KEY,
    CustomerName VARCHAR(100) NOT NULL,
    CustomerCity VARCHAR(50) NOT NULL
);

CREATE TABLE CustomerPhones(
    CustomerID VARCHAR(10) NOT NULL,
    CustomerPhone INT(10),
    PRIMARY KEY (CustomerID, CustomerPhone),
    FOREIGN KEY (CustomerID) REFERENCES Customers(CustomerID)
);

CREATE TABLE Orders(
    OrderID INT(10) NOT NULL,
    ProductID VARCHAR(10) NOT NULL,
    CustomerID VARCHAR(10) NOT NULL,
    PRIMARY KEY (OrderID, ProductID),
    FOREIGN KEY (ProductID) REFERENCES Products(ProductID),
    FOREIGN KEY (CustomerID) REFERENCES Customers(CustomerID)
);

ALTER TABLE CustomerPhones
MODIFY COLUMN CustomerPhone VARCHAR(10);




-- INSERTIONS:

INSERT INTO Customers VALUES
('C01', 'Sunita Rai', 'Kathmandu'),
('C02', 'Rajan Thapa', 'Pokhara');

INSERT INTO CustomerPhones VALUES
('C01', '9841000001'),
('C01', '9841000009'),
('C02', '9862000002');

INSERT INTO Products VALUES
('P01', 'Wireless Mouse', 850),
('P02', 'USB-C Cable', 350);

INSERT INTO Orders VALUES
(101, 'P01', 'C01'),
(102, 'P02', 'C01'),
(103, 'P01', 'C02');

SELECT
    c.CustomerName AS Customer,
    o.OrderID AS OrderID,
    p.ProductName AS ProductName
FROM Customers c
INNER JOIN Orders o ON c.CustomerID = o.CustomerID
INNER JOIN Products p ON p.ProductID = o.ProductID;

SELECT
    c.CustomerID,
    c.CustomerName AS Customer,
    c.CustomerCity,
    o.OrderID AS OrderID,
    o.ProductID AS ProductID
FROM Customers c
LEFT JOIN Orders o
ON c.CustomerID = o.CustomerID;




-- VIEWS:

CREATE VIEW vw_KathmanduOrders AS
SELECT
    c.CustomerName AS Customer,
    c.CustomerCity AS City,
    o.OrderID AS OrderID,
    p.ProductName AS ProductName,
    p.Price AS Price
FROM Customers c
INNER JOIN Orders o ON c.CustomerID = o.CustomerID
INNER JOIN Products p ON p.ProductID = o.ProductID
WHERE c.CustomerCity = 'Kathmandu';

SELECT * FROM vw_KathmanduOrders;




-- AGGREGATE FUNCTIONS:

-- Total Orders:
SELECT COUNT(*) AS TotalOrders
FROM Orders;

-- Total Revenue:
SELECT SUM(p.Price) AS TotalRevenue
FROM Orders o
INNER JOIN Products p ON p.ProductID = o.ProductID;

-- Average price of Order:
SELECT ROUND(AVG(p.Price), 2) AS AverageOrderValue
FROM Orders o
INNER JOIN Products p ON p.ProductID = o.ProductID;

-- Min Max Order Prices:
SELECT MAX(Price) AS HighestPrice,
       MIN(Price) AS LowestPrice
FROM Products;




-- GROUP BY:

-- How many orders has each customer placed?
SELECT c.CustomerName AS Customer,
       COUNT(o.OrderID) AS NumberOfOrders
FROM Customers c
LEFT JOIN Orders o ON c.CustomerID = o.CustomerID
GROUP BY c.CustomerID, c.CustomerName
ORDER BY NumberOfOrders DESC;





-- NORMAL VIEW:
CREATE VIEW vw_CustomerOrders AS
SELECT
    c.CustomerName AS Customer,
    o.OrderID AS OrderID,
    p.ProductName AS ProductName
FROM Customers c
INNER JOIN Orders o ON c.CustomerID = o.CustomerID
INNER JOIN Products p ON p.ProductID = o.ProductID;

SELECT * FROM vw_CustomerOrders;

SELECT Customer FROM vw_CustomerOrders;




-- CTE:
WITH cte_CustomerOrders AS
(
SELECT
    c.CustomerName AS Customer,
    o.OrderID AS OrderID,
    p.ProductName AS ProductName
FROM Customers c
INNER JOIN Orders o ON c.CustomerID = o.CustomerID
INNER JOIN Products p ON p.ProductID = o.ProductID
)
SELECT * FROM cte_CustomerOrders;