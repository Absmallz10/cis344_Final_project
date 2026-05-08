DROP DATABASE IF EXISTS real_estate_portal_db;
CREATE DATABASE real_estate_portal_db;
USE real_estate_portal_db;

CREATE TABLE Users (
  userId INT NOT NULL UNIQUE AUTO_INCREMENT,
  userName VARCHAR(50) NOT NULL UNIQUE,
  contactInfo VARCHAR(200),
  passwordHash VARCHAR(255) NOT NULL,
  userType ENUM('agent', 'buyer', 'renter') NOT NULL,
  PRIMARY KEY (userId)
);

CREATE TABLE Properties (
  propertyId INT NOT NULL UNIQUE AUTO_INCREMENT,
  title VARCHAR(100) NOT NULL,
  propertyType VARCHAR(50) NOT NULL,
  address VARCHAR(200) NOT NULL,
  city VARCHAR(100) NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  status ENUM('available', 'sold', 'rented') NOT NULL DEFAULT 'available',
  agentId INT NOT NULL,
  PRIMARY KEY (propertyId),
  CONSTRAINT fk_properties_agent FOREIGN KEY (agentId) REFERENCES Users(userId)
);

CREATE TABLE Inquiries (
  inquiryId INT NOT NULL UNIQUE AUTO_INCREMENT,
  userId INT NOT NULL,
  propertyId INT NOT NULL,
  message VARCHAR(255) NOT NULL,
  inquiryDate DATETIME NOT NULL,
  PRIMARY KEY (inquiryId),
  CONSTRAINT fk_inquiries_user FOREIGN KEY (userId) REFERENCES Users(userId),
  CONSTRAINT fk_inquiries_property FOREIGN KEY (propertyId) REFERENCES Properties(propertyId)
);

CREATE TABLE Transactions (
  transactionId INT NOT NULL UNIQUE AUTO_INCREMENT,
  propertyId INT NOT NULL,
  userId INT NOT NULL,
  transactionType ENUM('sale', 'rental') NOT NULL,
  transactionDate DATETIME NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (transactionId),
  CONSTRAINT fk_transactions_property FOREIGN KEY (propertyId) REFERENCES Properties(propertyId),
  CONSTRAINT fk_transactions_user FOREIGN KEY (userId) REFERENCES Users(userId)
);

CREATE TABLE Favorites (
  favoriteId INT NOT NULL UNIQUE AUTO_INCREMENT,
  userId INT NOT NULL,
  propertyId INT NOT NULL,
  savedDate DATETIME NOT NULL,
  PRIMARY KEY (favoriteId),
  CONSTRAINT fk_favorites_user FOREIGN KEY (userId) REFERENCES Users(userId),
  CONSTRAINT fk_favorites_property FOREIGN KEY (propertyId) REFERENCES Properties(propertyId),
  CONSTRAINT uq_user_property UNIQUE (userId, propertyId)
);

DELIMITER $$
CREATE PROCEDURE AddOrUpdateUser(
  IN p_userId INT,
  IN p_userName VARCHAR(50),
  IN p_contactInfo VARCHAR(200),
  IN p_passwordHash VARCHAR(255),
  IN p_userType ENUM('agent', 'buyer', 'renter')
)
BEGIN
  IF p_userId IS NULL OR p_userId = 0 THEN
    INSERT INTO Users(userName, contactInfo, passwordHash, userType)
    VALUES(p_userName, p_contactInfo, p_passwordHash, p_userType);
  ELSE
    UPDATE Users
    SET userName = p_userName,
        contactInfo = p_contactInfo,
        passwordHash = p_passwordHash,
        userType = p_userType
    WHERE userId = p_userId;
  END IF;
END$$

CREATE PROCEDURE ProcessTransaction(
  IN p_propertyId INT,
  IN p_userId INT,
  IN p_transactionType ENUM('sale', 'rental'),
  IN p_amount DECIMAL(12,2)
)
BEGIN
  INSERT INTO Transactions(propertyId, userId, transactionType, transactionDate, amount)
  VALUES(p_propertyId, p_userId, p_transactionType, NOW(), p_amount);
END$$

CREATE TRIGGER AfterTransactionInsert
AFTER INSERT ON Transactions
FOR EACH ROW
BEGIN
  IF NEW.transactionType = 'sale' THEN
    UPDATE Properties SET status = 'sold' WHERE propertyId = NEW.propertyId;
  ELSEIF NEW.transactionType = 'rental' THEN
    UPDATE Properties SET status = 'rented' WHERE propertyId = NEW.propertyId;
  END IF;
END$$
DELIMITER ;

CREATE VIEW PropertyListingView AS
SELECT
  p.propertyId,
  p.title,
  p.propertyType,
  p.address,
  p.city,
  p.price,
  p.status,
  u.userName AS agentName
FROM Properties p
JOIN Users u ON p.agentId = u.userId;

INSERT INTO Users(userName, contactInfo, passwordHash, userType) VALUES
('agent1', 'agent1@email.com | 929-111-1111', '$2y$10$wHq6lHxZQ2QShR4ODZ.J5.tyB8KXtzdNTb.zwM1itgl1j3WgKSL2K', 'agent'),
('buyer1', 'buyer1@email.com | 929-222-2222', '$2y$10$wHq6lHxZQ2QShR4ODZ.J5.tyB8KXtzdNTb.zwM1itgl1j3WgKSL2K', 'buyer'),
('renter1', 'renter1@email.com | 929-333-3333', '$2y$10$wHq6lHxZQ2QShR4ODZ.J5.tyB8KXtzdNTb.zwM1itgl1j3WgKSL2K', 'renter'),
('agent2', 'agent2@email.com | 929-444-4444', '$2y$10$wHq6lHxZQ2QShR4ODZ.J5.tyB8KXtzdNTb.zwM1itgl1j3WgKSL2K', 'agent');

INSERT INTO Properties(title, propertyType, address, city, price, status, agentId) VALUES
('Modern Family House', 'House', '100 Ablekuma street', 'Accra', 750000.00, 'available', 1),
('Downtown Apartment', 'Apartment', '45 River Road Apt 8B', 'Jersey City', 2800.00, 'available', 1),
('Luxury Condo', 'Condo', '300 Ocean Avenue Unit 12', 'Newark', 450000.00, 'available', 4),
('Cozy Rental Studio', 'Studio', '19 Park Lane', 'Hoboken', 1800.00, 'available', 4);

INSERT INTO Inquiries(userId, propertyId, message, inquiryDate) VALUES
(2, 1, 'I am interested in scheduling a tour for this house.', NOW()),
(3, 2, 'Is this apartment available for move-in next month?', NOW()),
(2, 3, 'Can I get more details about the condo fees?', NOW());

INSERT INTO Favorites(userId, propertyId, savedDate) VALUES
(2, 1, NOW()),
(2, 3, NOW()),
(3, 2, NOW());

CALL ProcessTransaction(1, 2, 'sale', 750000.00);
CALL ProcessTransaction(2, 3, 'rental', 2800.00);
CALL ProcessTransaction(3, 2, 'sale', 450000.00);

SELECT * FROM Users;
SELECT * FROM Properties;
SELECT * FROM Inquiries;
SELECT * FROM Transactions;
SELECT * FROM Favorites;
SELECT * FROM PropertyListingView;
