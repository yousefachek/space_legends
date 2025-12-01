<?php
require_once __DIR__ . '/../model/Category.php';

class CategoryController {
    private $categoryModel;

    public function __construct() {
        $this->categoryModel = new Category();
    }

    // Back office: Manage categories (list, add, edit, delete)
    public function manage() {
        $categories = $this->categoryModel->readAll();
        include __DIR__ . '/../view/back_office/manage_categories.php';
    }

    // Create category
    public function create() {
        $name = $_POST['name'];
        $this->categoryModel->create($name);
        header('Location: index.php?action=manage_categories');
    }

    // Update category
    public function update($id) {
        $name = $_POST['name'];
        $image = isset($_POST['image']) ? $_POST['image'] : null;
        $this->categoryModel->update($id, $name, $image);
        header('Location: index.php?action=manage_categories');
    }

    // Delete category
    public function delete($id) {
        $this->categoryModel->delete($id);
        header('Location: index.php?action=manage_categories');
    }
}
?>
