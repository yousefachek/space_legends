<?php
require_once __DIR__ . '/../configuration/config.php';

class Category {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    // Create a new category
    public function create($name, $image = null) {
        $stmt = $this->pdo->prepare("INSERT INTO categories (name, image) VALUES (?, ?)");
        return $stmt->execute([$name, $image]);
    }

    // Read all categories
    public function readAll() {
        $stmt = $this->pdo->query("SELECT * FROM categories ORDER BY name");
        return $stmt->fetchAll();
    }

    // Read a single category by ID
    public function read($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Update a category
    public function update($id, $name, $image = null) {
        if ($image !== null) {
            $stmt = $this->pdo->prepare("UPDATE categories SET name = ?, image = ? WHERE id = ?");
            return $stmt->execute([$name, $image, $id]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
            return $stmt->execute([$name, $id]);
        }
    }

    // Delete a category
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
