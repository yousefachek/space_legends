<?php
require_once __DIR__ . '/../model/Article.php';
require_once __DIR__ . '/../model/Category.php';

class ArticleController {
    private $articleModel;
    private $categoryModel;

    public function __construct() {
        $this->articleModel = new Article();
        $this->categoryModel = new Category();
    }

    // Add or update rating for article
    public function rateArticle($article_id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rating = intval($_POST['rating'] ?? 0);
            $user_identifier = $_POST['user_identifier'] ?? null; // For now accept user id or IP etc.
            if ($rating >= 1 && $rating <= 5) {
                $this->articleModel->addOrUpdateRating($article_id, $user_identifier, $rating);
            }
            header("Location: index.php?action=article&id=$article_id");
            exit;
        }
    }

    // Front office: List articles by category or all, with only published articles shown
    public function index($category_id = null, $page = 1, $limit = 5) {
        $offset = ($page - 1) * $limit;
        if ($category_id) {
            $articles = $this->articleModel->readByCategory($category_id, true, $limit, $offset);
        } else {
            $articles = $this->articleModel->readAll(true, $limit, $offset);
        }
        $categories = $this->categoryModel->readAll();
        $currentPage = $page;
        include __DIR__ . '/../view/front_office/home.php';
    }

    // Front office: Show single article
    public function show($id) {
        $article = $this->articleModel->read($id);
        include __DIR__ . '/../view/front_office/article.php';
    }

    // Back office: List all articles, include all statuses with pagination
    public function list($page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        $articles = $this->articleModel->readAll(false, $limit, $offset);
        include __DIR__ . '/../view/back_office/list_articles.php';
    }

    // Back office: Show add form
    public function addForm() {
        $categories = $this->categoryModel->readAll();
        include __DIR__ . '/../view/back_office/add_article.php';
    }

    // Back office: Create article (with status)
    public function create() {
        $title = trim($_POST['title']);
        $introduction = trim($_POST['introduction']);
        $content = trim($_POST['content']);
        $image = trim($_POST['image']);
        $category_id = intval($_POST['category_id']);
        $status = isset($_POST['status']) ? $_POST['status'] : 'published';

        // Basic validation
        if (empty($title) || empty($introduction) || empty($content) || !$category_id) {
            header('Location: index.php?action=add_article&error=missing_fields');
            exit();
        }

        $this->articleModel->create($title, $introduction, $content, $image, $category_id, $status);
        header('Location: index.php?action=list_articles');
    }

    // Back office: Show edit form
    public function editForm($id) {
        $article = $this->articleModel->read($id);
        $categories = $this->categoryModel->readAll();
        include __DIR__ . '/../view/back_office/edit_article.php';
    }

    // Back office: Update article (with status)
    public function update($id) {
        $title = $_POST['title'];
        $introduction = $_POST['introduction'];
        $content = $_POST['content'];
        $image = $_POST['image'];
        $category_id = $_POST['category_id'];
        $status = isset($_POST['status']) ? $_POST['status'] : 'published';

        $this->articleModel->update($id, $title, $introduction, $content, $image, $category_id, $status);
        header('Location: index.php?action=list_articles');
    }

    // Back office: Delete article
    public function delete($id) {
        $this->articleModel->delete($id);
        header('Location: index.php?action=list_articles');
    }
}
?>
