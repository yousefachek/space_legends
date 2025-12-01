<?php
require_once __DIR__ . '/../configuration/config.php';

class Article {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    // Create a new article
    public function create($title, $introduction, $content, $image, $category_id, $status = 'published') {
        $stmt = $this->pdo->prepare("INSERT INTO articles (title, introduction, content, image, category_id, status, average_rating) VALUES (?, ?, ?, ?, ?, ?, 0)");
        return $stmt->execute([$title, $introduction, $content, $image, $category_id, $status]);
    }
    
    // Add or update rating for article by user
    public function addOrUpdateRating($article_id, $user_identifier, $rating) {
        // Insert new or update existing rating from user for article
        $sql = "INSERT INTO article_ratings (article_id, user_identifier, rating) VALUES (:article_id, :user_identifier, :rating)
                ON DUPLICATE KEY UPDATE rating = :rating_update";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':article_id' => $article_id,
            ':user_identifier' => $user_identifier,
            ':rating' => $rating,
            ':rating_update' => $rating,
        ]);
        // update average rating in articles table
        $updateSql = "UPDATE articles 
                      SET average_rating = (SELECT AVG(rating) FROM article_ratings WHERE article_id = :article_id)
                      WHERE id = :article_id";
        $updateStmt = $this->pdo->prepare($updateSql);
        $updateStmt->execute([':article_id' => $article_id]);
    }

    // Get average rating for article
    public function getAverageRating($article_id) {
        $stmt = $this->pdo->prepare("SELECT average_rating FROM articles WHERE id = ?");
        $stmt->execute([$article_id]);
        $row = $stmt->fetch();
        return $row ? $row['average_rating'] : 0;
    }

    // Read all articles (optionally only published)
    public function readAll($onlyPublished = false, $limit = null, $offset = null) {
        $sql = "SELECT articles.*, categories.name AS category_name FROM articles JOIN categories ON articles.category_id = categories.id ";
        if ($onlyPublished) {
            $sql .= "WHERE status = 'published' ";
        }
        $sql .= "ORDER BY articles.created_at DESC ";
        if ($limit !== null && $offset !== null) {
            $sql .= "LIMIT :limit OFFSET :offset";
        }
        $stmt = $this->pdo->prepare($sql);
        if ($limit !== null && $offset !== null) {
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Read articles by category (optionally only published)
    public function readByCategory($category_id, $onlyPublished = false) {
        if ($onlyPublished) {
            $stmt = $this->pdo->prepare("SELECT articles.*, categories.name AS category_name FROM articles JOIN categories ON articles.category_id = categories.id WHERE articles.category_id = ? AND status = 'published' ORDER BY articles.created_at DESC");
        } else {
            $stmt = $this->pdo->prepare("SELECT articles.*, categories.name AS category_name FROM articles JOIN categories ON articles.category_id = categories.id WHERE articles.category_id = ? ORDER BY articles.created_at DESC");
        }
        $stmt->execute([$category_id]);
        return $stmt->fetchAll();
    }

    // Read a single article by ID
    public function read($id) {
        $stmt = $this->pdo->prepare("SELECT articles.*, categories.name AS category_name FROM articles JOIN categories ON articles.category_id = categories.id WHERE articles.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Update an article
    public function update($id, $title, $introduction, $content, $image, $category_id, $status = 'published') {
        $stmt = $this->pdo->prepare("UPDATE articles SET title = ?, introduction = ?, content = ?, image = ?, category_id = ?, status = ? WHERE id = ?");
        return $stmt->execute([$title, $introduction, $content, $image, $category_id, $status, $id]);
    }

    // Delete an article
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM articles WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
