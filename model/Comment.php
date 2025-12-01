<?php
require_once 'configuration/config.php';


class Comment
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function create($article_id, $user_name, $content)
    {
        $sql = "INSERT INTO comments (article_id, user_name, content) VALUES (:article_id, :user_name, :content)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':article_id' => $article_id,
            ':user_name' => $user_name,
            ':content' => $content
        ]);
    }

    // Increment like count
    public function incrementLike($comment_id)
    {
        $sql = "UPDATE comments SET likes = likes + 1 WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $comment_id]);
    }

    // Increment dislike count
    public function incrementDislike($comment_id)
    {
        $sql = "UPDATE comments SET dislikes = dislikes + 1 WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $comment_id]);
    }

    public function getByArticleId($article_id)
    {
        $sql = "SELECT * FROM comments WHERE article_id = :article_id ORDER BY created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':article_id' => $article_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM comments WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $user_name, $content)
    {
        $sql = "UPDATE comments SET user_name = :user_name, content = :content, updated_at = NOW() WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':user_name' => $user_name,
            ':content' => $content
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM comments WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function getAll()
    {
        $sql = "SELECT comments.*, articles.title AS article_title FROM comments
                JOIN articles ON comments.article_id = articles.id
                ORDER BY comments.created_at DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
