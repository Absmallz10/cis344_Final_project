<?php

require_once __DIR__ . '/database.php';

class RealEstateDatabase {

    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function addUser($userName, $contactInfo, $passwordHash, $userType) {

        $stmt = $this->conn->prepare("
            INSERT INTO Users(userName, contactInfo, passwordHash, userType)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssss",
            $userName,
            $contactInfo,
            $passwordHash,
            $userType
        );

        return $stmt->execute();
    }

    public function addProperty(
        $title,
        $propertyType,
        $address,
        $city,
        $price,
        $status,
        $agentId
    ) {

        $stmt = $this->conn->prepare("
            INSERT INTO Properties
            (title, propertyType, address, city, price, status, agentId)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssdsi",
            $title,
            $propertyType,
            $address,
            $city,
            $price,
            $status,
            $agentId
        );

        return $stmt->execute();
    }

    public function addInquiry($userId, $propertyId, $message) {

        $stmt = $this->conn->prepare("
            INSERT INTO Inquiries(userId, propertyId, message, inquiryDate)
            VALUES (?, ?, ?, NOW())
        ");

        $stmt->bind_param(
            "iis",
            $userId,
            $propertyId,
            $message
        );

        return $stmt->execute();
    }

    public function getProperties() {

        $result = $this->conn->query("
            SELECT * FROM PropertyListingView
        ");

        return $result;
    }

    public function getPropertyById($propertyId) {

        $stmt = $this->conn->prepare("
            SELECT * FROM Properties
            WHERE propertyId = ?
        ");

        $stmt->bind_param("i", $propertyId);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function getUserByUsername($userName) {

        $stmt = $this->conn->prepare("
            SELECT * FROM Users
            WHERE userName = ?
        ");

        $stmt->bind_param("s", $userName);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function getUserDetails($userId) {

        $stmt = $this->conn->prepare("
            SELECT * FROM Users
            WHERE userId = ?
        ");

        $stmt->bind_param("i", $userId);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function getUserInquiries($userId) {

        $stmt = $this->conn->prepare("
            SELECT * FROM Inquiries
            WHERE userId = ?
        ");

        $stmt->bind_param("i", $userId);

        $stmt->execute();

        return $stmt->get_result();
    }

    public function getUserFavorites($userId) {

        $stmt = $this->conn->prepare("
            SELECT Properties.*
            FROM Favorites
            JOIN Properties
            ON Favorites.propertyId = Properties.propertyId
            WHERE Favorites.userId = ?
        ");

        $stmt->bind_param("i", $userId);

        $stmt->execute();

        return $stmt->get_result();
    }

    public function addFavorite($userId, $propertyId) {

        $stmt = $this->conn->prepare("
            INSERT INTO Favorites(userId, propertyId, savedDate)
            VALUES (?, ?, NOW())
        ");

        $stmt->bind_param(
            "ii",
            $userId,
            $propertyId
        );

        return $stmt->execute();
    }
}

?>