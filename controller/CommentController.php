<?php
require_once 'model/Comment.php';

class CommentController
{
    private $commentModel;

    public function __construct()
    {
        $this->commentModel = new Comment();
    }

    // Front Office: show comments for article and add form submission
    public function listByArticle($article_id)
    {
        $comments = $this->commentModel->getByArticleId($article_id);
        include 'view/front_office/comments.php';
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $article_id = isset($_POST['article_id']) ? intval($_POST['article_id']) : null;
            $user_name = trim($_POST['user_name'] ?? '');
            $content = trim($_POST['content'] ?? '');

            $errors = $this->validate($user_name, $content);

            if (empty($errors) && $article_id) {
                $this->commentModel->create($article_id, $user_name, $content);
                header("Location: index.php?action=article&id=$article_id");
                exit;
            } else {
                $article_id = $article_id ?? null;
                $comments = $this->commentModel->getByArticleId($article_id);
                include 'view/front_office/comments.php';
            }
        }
    }

    // Like comment
    public function like($comment_id)
    {
        $this->commentModel->incrementLike($comment_id);
        $comment = $this->commentModel->getById($comment_id);
        header("Location: index.php?action=article&id=" . $comment['article_id']);
        exit;
    }

    // Dislike comment
    public function dislike($comment_id)
    {
        $this->commentModel->incrementDislike($comment_id);
        $comment = $this->commentModel->getById($comment_id);
        header("Location: index.php?action=article&id=" . $comment['article_id']);
        exit;
    }

    public function editForm($id)
    {
        $comment = $this->commentModel->getById($id);
        if ($comment) {
            include 'view/front_office/edit_comment.php';
        } else {
            header('Location: index.php');
            exit;
        }
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_name = trim($_POST['user_name'] ?? '');
            $content = trim($_POST['content'] ?? '');

            $errors = $this->validate($user_name, $content);

            if (empty($errors)) {
                $this->commentModel->update($id, $user_name, $content);
                $comment = $this->commentModel->getById($id);
                header("Location: index.php?action=article&id=" . $comment['article_id']);
                exit;
            } else {
                $comment = $this->commentModel->getById($id);
                include 'view/front_office/edit_comment.php';
            }
        }
    }

    public function delete($id)
    {
        $comment = $this->commentModel->getById($id);
        if ($comment) {
            $this->commentModel->delete($id);
            header("Location: index.php?action=article&id=" . $comment['article_id']);
            exit;
        } else {
            header('Location: index.php');
            exit;
        }
    }

    // Back Office: list all comments
    public function list()
    {
        $comments = $this->commentModel->getAll();
        include 'view/back_office/list_comments.php';
    }

    public function validate($user_name, $content)
    {
        $errors = [];
        if (empty($user_name)) {
            $errors[] = "User name is required.";
        }
        if (empty($content)) {
            $errors[] = "Comment content is required.";
        }
        return $errors;
    }
}
?>
