<?php
require_once '../config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = (int)$_POST['category_id'];
    $status = $_POST['status'];

    if ($title == '' || $content == '') {
        $message = "Title and content are required!";
    } else {
        // Handle image upload (only jpg, png, gif, webp)
        $image = '';
        if (!empty($_FILES['image']['name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $image = time() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $image);
            } else {
                $message = "Only image files are allowed!";
            }
        }

        if ($message == '') {
            $stmt = $pdo->prepare("INSERT INTO posts (title, content, image, category_id, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $content, $image, $category_id, $status]);
            header("Location: posts.php?msg=Lesson added successfully!");
            exit();
        }
    }
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

$page = 'posts';
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
      <h1 class="h2"><i class="bi bi-journal-plus"></i> Add New Lesson</h1>
      <a href="posts.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to Lessons</a>
    </div>

    <?php if ($message): ?>
      <div class="alert alert-danger"><?php echo e($message); ?></div>
    <?php endif; ?>

    <div class="card">
      <div class="card-header">Create New Lesson</div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Lesson Title</label>
            <input type="text" class="form-control" name="title" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea class="form-control" name="content" rows="6" required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Subject</label>
            <select class="form-select" name="category_id" required>
              <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c['id']; ?>"><?php echo e($c['name']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
              <option value="draft">Draft</option>
              <option value="published">Published</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Featured Image</label>
            <input type="file" class="form-control" name="image">
          </div>
          <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> Create Lesson</button>
        </form>
      </div>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
