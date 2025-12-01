<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Space Legends - Front Office</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        <h1>Welcome to Space Legends</h1>
        <p>Explore articles about stars, planets, and galaxies.</p>

        <!-- Image Gallery Section -->
        <div class="row my-4">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <div class="col-6 col-md-2 mb-3">
                    <img src="view/front_office/image<?php echo $i; ?>.png" class="img-fluid rounded" alt="Gallery Image <?php echo $i; ?>">
                </div>
            <?php endfor; ?>
        </div>

        <div class="row">
            <?php foreach ($categories as $category): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($category['name']); ?></h5>
                            <a href="index.php?action=home&category_id=<?php echo $category['id']; ?>" class="btn btn-primary">View Articles</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <h2>Articles</h2>
        <div class="row">
            <?php foreach ($articles as $article): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <?php if ($article['image']): ?>
                            <img src="<?php echo htmlspecialchars($article['image']); ?>" class="card-img-top" alt="Article Image">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($article['title']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($article['introduction']); ?></p>
                            <p class="text-muted">Category: <?php echo htmlspecialchars($article['category_name']); ?></p>
                            <a href="index.php?action=article&id=<?php echo $article['id']; ?>" class="btn btn-secondary">Read More</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (isset($currentPage)): ?>
        <nav aria-label="Article pagination">
            <ul class="pagination justify-content-center">
                <?php if ($currentPage > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="index.php?action=home&page=<?php echo $currentPage - 1; ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <?php endif; ?>
                <li class="page-item active"><a class="page-link" href="#"><?php echo $currentPage; ?></a></li>
                <li class="page-item">
                    <a class="page-link" href="index.php?action=home&page=<?php echo $currentPage + 1; ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
