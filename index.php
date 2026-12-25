<?php
require_once 'config/database.php';

// Optional filter by subject
$cat = (int)($_GET['cat'] ?? 0);
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

if ($cat) {
    $stmt = $pdo->prepare("SELECT posts.*, categories.name AS category_name FROM posts
        JOIN categories ON posts.category_id = categories.id
        WHERE status='published' AND category_id = ? ORDER BY created_at DESC");
    $stmt->execute([$cat]);
} else {
    $stmt = $pdo->query("SELECT posts.*, categories.name AS category_name FROM posts
        JOIN categories ON posts.category_id = categories.id
        WHERE status='published' ORDER BY created_at DESC");
}
$posts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Learning Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="index.php">🎓 Student Learning Hub</a>
      <a href="admin/index.php" class="btn btn-outline-light btn-sm">Teacher Login</a>
    </div>
  </nav>

  <div class="container mt-4">
    <h1 class="mb-3">Latest Lessons</h1>

    <!-- Subject filter -->
    <div class="mb-4">
      <a href="index.php" class="btn btn-sm <?php echo $cat ? 'btn-outline-primary' : 'btn-primary'; ?>">All</a>
      <?php foreach ($categories as $c): ?>
        <a href="index.php?cat=<?php echo $c['id']; ?>"
           class="btn btn-sm <?php echo $cat == $c['id'] ? 'btn-primary' : 'btn-outline-primary'; ?>">
          <?php echo e($c['name']); ?>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if (!$posts): ?>
      <p class="text-muted">No lessons yet.</p>
    <?php endif; ?>

    <?php foreach ($posts as $post): ?>
      <div class="d-flex border-bottom pb-3 mb-3">
        <?php if (!empty($post['image'])): ?>
          <div class="flex-shrink-0 me-3">
            <img src="uploads/<?php echo e($post['image']); ?>" alt="<?php echo e($post['title']); ?>" width="150" class="rounded">
          </div>
        <?php endif; ?>
        <div class="flex-grow-1">
          <span class="badge bg-info text-dark"><?php echo e($post['category_name']); ?></span>
          <h4><?php echo e($post['title']); ?></h4>
          <p class="text-muted mb-2"><?php echo date('F j, Y', strtotime($post['created_at'])); ?> | 👁 <?php echo $post['views']; ?> views</p>
          <p class="mb-2"><?php echo e(substr(strip_tags($post['content']), 0, 200)); ?>...</p>
          <a href="post.php?id=<?php echo $post['id']; ?>" class="btn btn-outline-primary btn-sm">Read Lesson</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">&copy; 2025 Student Learning Hub</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
