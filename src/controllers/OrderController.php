<?php
class OrderController {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function createOrder($userId, $productId) {
        $query = "INSERT INTO orders (userId, productId, status) VALUES (:userId, :productId, 'pending')";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':userId', $userId);
        $stmt->bindParam(':productId', $productId);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function getOrderDetails($orderId) {
        $query = "SELECT * FROM orders WHERE id = :orderId";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':orderId', $orderId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>