<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title><?php echo htmlspecialchars($article['title']); ?> - Space Legends</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/style.css" rel="stylesheet"/>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Space Legends</a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php?action=back_office">Back Office</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h1><?php echo htmlspecialchars($article['title']); ?></h1>
    <p><em>Category: <?php echo htmlspecialchars($article['category_name']); ?></em></p>
    <?php if ($article['image']): ?>
        <img src="<?php echo htmlspecialchars($article['image']); ?>" alt="Article image" class="img-fluid mb-3"/>
    <?php endif; ?>
    <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
    <div class="article-rating mb-3">
        <h4>Article Rating</h4>
        <p>Average Rating: <?php echo number_format($article['average_rating'], 2); ?> / 5</p>
        <form method="post" action="index.php?action=rate_article&id=<?php echo $article['id']; ?>">
            <div class="mb-2">
                <label for="rating" class="form-label">Rate this article:</label>
                <select id="rating" name="rating" class="form-select" required>
                    <option value="">Select...</option>
                    <option value="1">1 - Poor</option>
                    <option value="2">2 - Fair</option>
                    <option value="3">3 - Good</option>
                    <option value="4">4 - Very Good</option>
                    <option value="5">5 - Excellent</option>
                </select>
            </div>
            <input type="hidden" name="user_identifier" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>"/>
            <button type="submit" class="btn btn-primary">Submit Rating</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
