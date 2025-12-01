<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Back Office - Space Legends</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php?action=back_office">Back Office</a>
            <div class="navbar-nav">
                <a class="nav-link" href="index.php">Front Office</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Back Office Dashboard</h1>

        <!-- Image Gallery Section -->
        <div class="row my-4">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <div class="col-6 col-md-2 mb-3">
                    <img src="view/back_office/image<?php echo $i; ?>.png" class="img-fluid rounded" alt="Dashboard Image <?php echo $i; ?>">
                </div>
            <?php endfor; ?>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Manage Articles</h5>
                        <a href="index.php?action=list_articles" class="btn btn-primary">View Articles</a>
                        <a href="index.php?action=add_article" class="btn btn-success">
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Manage Categories</h5>
                        <a href="index.php?action=manage_categories" class="btn btn-primary">View Categories</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
