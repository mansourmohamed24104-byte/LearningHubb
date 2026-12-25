<?php
require_once 'config/database.php';

$post_id = (int)($_GET['id'] ?? 0);

// Get lesson
$stmt = $pdo->prepare("SELECT posts.*, categories.name AS category_name FROM posts
    JOIN categories ON posts.category_id = categories.id
    WHERE posts.id = ? AND status = 'published'");
$stmt->execute([$post_id]);
$post = $stmt->fetch();
if (!$post) { die("Lesson not found!"); }

// Save a student question (waits for teacher approval)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $comment = trim($_POST['comment']);

    if ($name && $email && $comment) {
        $pdo->prepare("INSERT INTO comments (post_id, name, email, comment) VALUES (?, ?, ?, ?)")
            ->execute([$post_id, $name, $email, $comment]);
        header("Location: post.php?id=$post_id&sent=1");   // avoids double-submit on refresh
        exit();
    }
}

// Count a view only when the page is opened normally (not after sending a question)
if (!isset($_GET['sent'])) {
    $pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post_id]);
    $post['views']++;
}

// Get approved questions
$stmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY created_at DESC");
$stmt->execute([$post_id]);
$comments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($post['title']); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="index.php">🎓 Student Learning Hub</a>
      <a href="index.php" class="btn btn-outline-light btn-sm">Home</a>
    </div>
  </nav>

  <div class="container mt-4">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <article>
          <span class="badge bg-info text-dark"><?php echo e($post['category_name']); ?></span>
          <h1 class="mb-3"><?php echo e($post['title']); ?></h1>
          <div class="text-muted mb-4">
            Posted on: <?php echo date('F j, Y', strtotime($post['created_at'])); ?> | Views: <?php echo $post['views']; ?>
          </div>
          <?php if (!empty($post['image'])): ?>
            <img src="uploads/<?php echo e($post['image']); ?>" alt="<?php echo e($post['title']); ?>" class="img-fluid mb-4 rounded">
          <?php endif; ?>
          <div class="mb-4"><?php echo nl2br(e($post['content'])); ?></div>
          <a href="index.php" class="btn btn-primary">Back to Lessons</a>
        </article>

        <!-- Questions -->
        <div class="mt-5">
          <h3>Ask a Question</h3>

          <?php if (isset($_GET['sent'])): ?>
            <div class="alert alert-success">Thanks! Your question will appear after the teacher approves it.</div>
          <?php endif; ?>

          <form method="POST" class="mb-4">
            <div class="row">
              <div class="col-md-6"><input type="text" name="name" class="form-control mb-2" placeholder="Your Name" required></div>
              <div class="col-md-6"><input type="email" name="email" class="form-control mb-2" placeholder="Your Email" required></div>
            </div>
            <textarea name="comment" class="form-control mb-2" rows="3" placeholder="Your Question or Comment" required></textarea>
            <button type="submit" class="btn btn-primary">Send</button>
          </form>

          <?php foreach ($comments as $c): ?>
            <div class="border p-3 mb-2">
              <strong><?php echo e($c['name']); ?></strong>
              <small class="text-muted"> - <?php echo date('M j, Y', strtotime($c['created_at'])); ?></small>
              <p class="mb-0"><?php echo e($c['comment']); ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">&copy; 2025 Student Learning Hub</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
