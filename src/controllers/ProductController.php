<?php
class ProductController {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function listProducts() {
        $query = "SELECT * FROM products";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>