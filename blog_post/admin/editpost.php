<?php
require_once '../config/database.php';

$message = '';
$message_type = '';
$post_id = $_GET['id'] ?? 0;

// Get post data
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    header('Location: posts.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];

    // Handle image upload
    $image = $post['image'];
    if ($_FILES['image']['name']) {
        $fileName = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $fileName);
        $image = $fileName;
    }

    // Update database
    $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, image = ?, category_id = ?, status = ? WHERE id = ?");
    $stmt->execute([$title, $content, $image, $category_id, $status, $post_id]);

    $message = "Post updated successfully!";
    $message_type = "success";
    echo "<script>window.location.href = 'posts.php';</script>";
    exit();
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<!-- Main Content Column -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="py-4">
        <!-- Page Title -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2"><i class="bi bi-pencil"></i> Edit Post</h1>
            <a href="posts.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Posts
            </a>
        </div>

        <!-- Edit Post Form -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-pencil-square"></i> Edit Blog Post
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Post Title *</label>
                        <input type="text" class="form-control" name="title"
                            value="<?php echo htmlspecialchars($post['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Content *</label>
                        <textarea class="form-control" name="content" rows="10"
                            required><?php echo htmlspecialchars($post['content']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select class="form-select" name="category_id" required>
                            <?php
                            $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
                            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($categories as $category) {
                                $selected = ($category['id'] == $post['category_id']) ? 'selected' : '';
                                echo '<option value="' . $category['id'] . '" ' . $selected . '>' . htmlspecialchars($category['name']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="draft" <?php echo ($post['status'] == 'draft') ? 'selected' : ''; ?>>Draft
                            </option>
                            <option value="published" <?php echo ($post['status'] == 'published') ? 'selected' : ''; ?>>
                                Published</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Featured Image</label>
                        <?php if ($post['image']): ?>
                            <div class="mb-2">
                                <img src="../uploads/<?php echo $post['image']; ?>" alt="Current Image"
                                    class="img-thumbnail" style="max-width: 200px;">
                                <p class="text-muted small">Current image</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" name="image" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>

                    <button type="submit" class="btn btn-warning btn-lg w-100">
                        <i class="bi bi-pencil-square"></i> Update Post
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>