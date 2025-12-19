<?php
require_once 'config/database.php';

// Get all published posts with category names
$posts = $pdo->query("SELECT posts.*, categories.name as category_name 
                      FROM posts 
                      LEFT JOIN categories ON posts.category_id = categories.id 
                      WHERE posts.status='published' 
                      ORDER BY posts.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-journal-text"></i> My Blog
            </a>
            <a href="admin/index.php" class="btn btn-outline-light btn-sm">
                <i class="bi bi-speedometer2"></i> Admin
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-primary text-white py-5">
        <div class="container">
            <h1 class="display-4">Welcome to My Blog</h1>
            <p class="lead">Discover interesting articles and stories</p>
        </div>
    </div>

    <!-- Posts Section -->
    <div class="container mt-5">
        <h2 class="mb-4">Latest Posts</h2>

        <?php if (empty($posts)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No posts available yet. Check back soon!
            </div>
        <?php else: ?>

            <?php foreach ($posts as $post): ?>
                <div class="card mb-4 shadow-sm">
                    <div class="row g-0">
                        <?php if (!empty($post['image'])): ?>
                            <div class="col-md-4">
                                <img src="uploads/<?php echo $post['image']; ?>"
                                    alt="<?php echo htmlspecialchars($post['title']); ?>" class="img-fluid rounded-start h-100"
                                    style="object-fit: cover;">
                            </div>
                        <?php endif; ?>

                        <div class="<?php echo !empty($post['image']) ? 'col-md-8' : 'col-12'; ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span
                                        class="badge bg-primary"><?php echo htmlspecialchars($post['category_name']); ?></span>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar"></i>
                                        <?php echo date('F j, Y', strtotime($post['created_at'])); ?>
                                    </small>
                                </div>

                                <h3 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h3>

                                <p class="card-text text-muted">
                                    <?php
                                    $content = strip_tags($post['content']);
                                    echo substr($content, 0, 200) . '...';
                                    ?>
                                </p>

                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="post.php?id=<?php echo $post['id']; ?>" class="btn btn-primary">
                                        Read More <i class="bi bi-arrow-right"></i>
                                    </a>
                                    <small class="text-muted">
                                        <i class="bi bi-eye"></i> <?php echo $post['views']; ?> views
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2025 My Blog. All rights reserved.</p>
            <small>Built with PHP & Bootstrap</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>