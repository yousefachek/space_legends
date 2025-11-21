<?php
require_once 'controller/ArticleController.php';
require_once 'controller/CategoryController.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'home';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;

$articleController = new ArticleController();
$categoryController = new CategoryController();

switch ($action) {
    // Front Office
    case 'home':
        $articleController->index($category_id);
        break;
    case 'article':
        if ($id) {
            $articleController->show($id);
        } else {
            header('Location: index.php');
        }
        break;

    // Back Office
    case 'back_office':
        include 'view/back_office/dashboard.php';
        break;
    case 'list_articles':
        $articleController->list();
        break;
    case 'add_article':
        $articleController->addForm();
        break;
    case 'create_article':
        $articleController->create();
        break;
    case 'edit_article':
        if ($id) {
            $articleController->editForm($id);
        } else {
            header('Location: index.php?action=list_articles');
        }
        break;
    case 'update_article':
        if ($id) {
            $articleController->update($id);
        } else {
            header('Location: index.php?action=list_articles');
        }
        break;
    case 'delete_article':
        if ($id) {
            $articleController->delete($id);
        } else {
            header('Location: index.php?action=list_articles');
        }
        break;
    case 'manage_categories':
        $categoryController->manage();
        break;
    case 'create_category':
        $categoryController->create();
        break;
    case 'update_category':
        if ($id) {
            $categoryController->update($id);
        } else {
            header('Location: index.php?action=manage_categories');
        }
        break;
    case 'delete_category':
        if ($id) {
            $categoryController->delete($id);
        } else {
            header('Location: index.php?action=manage_categories');
        }
        break;

    default:
        $articleController->index();
        break;
}
?>
