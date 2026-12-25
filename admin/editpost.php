<?php
require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) { die("Lesson not found!"); }

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = (int)$_POST['category_id'];
    $status = $_POST['status'];
    $image = $post['image'];   // keep the old image by default

    if ($title == '' || $content == '') {
        $message = "Title and content are required!";
    } else {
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
            $stmt = $pdo->prepare("UPDATE posts SET title=?, content=?, image=?, category_id=?, status=? WHERE id=?");
            $stmt->execute([$title, $content, $image, $category_id, $status, $id]);
            header("Location: posts.php?msg=Lesson updated successfully!");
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
      <h1 class="h2"><i class="bi bi-pencil-square"></i> Edit Lesson</h1>
      <a href="posts.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to Lessons</a>
    </div>

    <?php if ($message): ?>
      <div class="alert alert-danger"><?php echo e($message); ?></div>
    <?php endif; ?>

    <div class="card">
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Lesson Title</label>
            <input type="text" class="form-control" name="title" value="<?php echo e($post['title']); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea class="form-control" name="content" rows="6" required><?php echo e($post['content']); ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Subject</label>
            <select class="form-select" name="category_id">
              <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo $c['id'] == $post['category_id'] ? 'selected' : ''; ?>>
                  <?php echo e($c['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
              <option value="draft" <?php echo $post['status']=='draft' ? 'selected' : ''; ?>>Draft</option>
              <option value="published" <?php echo $post['status']=='published' ? 'selected' : ''; ?>>Published</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Featured Image</label>
            <?php if ($post['image']): ?>
              <div class="mb-2"><img src="../uploads/<?php echo e($post['image']); ?>" width="150" class="rounded"></div>
            <?php endif; ?>
            <input type="file" class="form-control" name="image">
            <small class="text-muted">Leave empty to keep the current image.</small>
          </div>
          <button type="submit" class="btn btn-warning w-100"><i class="bi bi-pencil-square"></i> Update Lesson</button>
        </form>
      </div>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
