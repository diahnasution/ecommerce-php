<?php

class Order {
    private $id;
    private $userId;
    private $productId;
    private $status;

    public function __construct($userId, $productId) {
        $this->userId = $userId;
        $this->productId = $productId;
        $this->status = 'pending'; // Default status
    }

    public function getId() {
        return $this->id;
    }

    public function getUserId() {
        return $this->userId;
    }

    public function getProductId() {
        return $this->productId;
    }

    public function getStatus() {
        return $this->status;
    }

    public function setStatus($status) {
        $this->status = $status;
    }

    public function save() {
        // Code to save the order to the database
        // This would typically involve a database connection and an INSERT query
    }

    public static function findById($id) {
        // Code to find an order by its ID from the database
        // This would typically involve a database connection and a SELECT query
    }

    public static function getAllOrders() {
        // Code to retrieve all orders from the database
        // This would typically involve a database connection and a SELECT query
    }
}