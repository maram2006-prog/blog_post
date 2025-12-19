<?php
require_once 'config/database.php';

$post_id = $_GET['id'] ?? 0;

// Get post with category name
$stmt = $pdo->prepare("SELECT posts.*, categories.name as category_name 
                       FROM posts 
                       LEFT JOIN categories ON posts.category_id = categories.id 
                       WHERE posts.id = ? AND posts.status = 'published'");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    header('Location: index.php');
    exit();
}

// Increase views
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post_id]);

// Add comment
if ($_POST) {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $comment = $_POST['comment'] ?? '';

    if ($name && $email && $comment) {
        $pdo->prepare("INSERT INTO comments (post_id, name, email, comment) VALUES (?, ?, ?, ?)")
            ->execute([$post_id, $name, $email, $comment]);
        header("Location: post.php?id=$post_id");
        exit();
    }
}

// Get approved comments
$comments_stmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY created_at DESC");
$comments_stmt->execute([$post_id]);
$comments = $comments_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - My Blog</title>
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
            <a href="index.php" class="btn btn-outline-light btn-sm">
                <i class="bi bi-house"></i> Home
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Post Content -->
                <article class="mb-5">
                    <!-- Category Badge -->
                    <span class="badge bg-primary mb-3">
                        <?php echo htmlspecialchars($post['category_name']); ?>
                    </span>

                    <!-- Post Title -->
                    <h1 class="mb-3"><?php echo htmlspecialchars($post['title']); ?></h1>

                    <!-- Post Meta -->
                    <div class="text-muted mb-4 d-flex justify-content-between align-items-center">
                        <span>
                            <i class="bi bi-calendar"></i>
                            <?php echo date('F j, Y', strtotime($post['created_at'])); ?>
                        </span>
                        <span>
                            <i class="bi bi-eye"></i> <?php echo $post['views']; ?> views
                        </span>
                    </div>

                    <!-- Featured Image -->
                    <?php if (!empty($post['image'])): ?>
                        <img src="uploads/<?php echo $post['image']; ?>"
                            alt="<?php echo htmlspecialchars($post['title']); ?>" class="img-fluid mb-4 rounded shadow">
                    <?php endif; ?>

                    <!-- Post Content -->
                    <div class="post-content mb-4 fs-5 lh-lg">
                        <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                    </div>

                    <hr class="my-4">

                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Posts
                    </a>
                </article>

                <!-- Comments Section -->
                <div class="mt-5">
                    <h3 class="mb-4">
                        <i class="bi bi-chat-dots"></i> Comments (<?php echo count($comments); ?>)
                    </h3>

                    <!-- Comment Form -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Leave a Comment</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Your Name *</label>
                                        <input type="text" name="name" class="form-control"
                                            placeholder="Enter your name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Your Email *</label>
                                        <input type="email" name="email" class="form-control"
                                            placeholder="Enter your email" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Your Comment *</label>
                                    <textarea name="comment" class="form-control" rows="4"
                                        placeholder="Write your comment here..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Post Comment
                                </button>
                                <small class="text-muted d-block mt-2">
                                    Your comment will be visible after approval by admin.
                                </small>
                            </form>
                        </div>
                    </div>

                    <!-- Comments List -->
                    <?php if (empty($comments)): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> No comments yet. Be the first to comment!
                        </div>
                    <?php else: ?>

                        <?php foreach ($comments as $comment): ?>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="mb-0">
                                            <i class="bi bi-person-circle"></i>
                                            <?php echo htmlspecialchars($comment['name']); ?>
                                        </h6>
                                        <small class="text-muted">
                                            <?php echo date('M j, Y \a\t g:i A', strtotime($comment['created_at'])); ?>
                                        </small>
                                    </div>
                                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2025 My Blog. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>