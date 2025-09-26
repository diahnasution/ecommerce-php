<?php
class Product {
    private $id;
    private $name;
    private $price;
    private $description;

    public function __construct($id, $name, $price, $description) {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->description = $description;
    }

    public function getId() {
        return $this->id;
    }

    public function getName() {
        return $this->name;
    }

    public function getPrice() {
        return $this->price;
    }

    public function getDescription() {
        return $this->description;
    }

    public static function listProducts($dbConnection) {
        $query = "SELECT * FROM products";
        $result = $dbConnection->query($query);
        $products = [];

        while ($row = $result->fetch_assoc()) {
            $products[] = new Product($row['id'], $row['name'], $row['price'], $row['description']);
        }

        return $products;
    }
}
?>