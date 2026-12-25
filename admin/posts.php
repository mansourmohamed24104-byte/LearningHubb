<?php
require_once '../config/database.php';

// DELETE
if (isset($_GET['del_id'])) {
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([(int)$_GET['del_id']]);
    header("Location: posts.php?msg=Lesson deleted!");
    exit();
}

$message = $_GET['msg'] ?? '';

// READ (join to show the subject name)
$posts = $pdo->query("SELECT posts.*, categories.name AS category_name
                      FROM posts JOIN categories ON posts.category_id = categories.id
                      ORDER BY posts.created_at DESC")->fetchAll();

$page = 'posts';
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
      <h1 class="h2"><i class="bi bi-journal-text"></i> Lessons Management</h1>
      <a href="addpost.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add New Lesson</a>
    </div>

    <?php if ($message): ?>
      <div class="alert alert-success alert-dismissible fade show">
        <?php echo e($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-header">All Lessons</div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead><tr><th>ID</th><th>Title</th><th>Subject</th><th>Status</th><th>Views</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach ($posts as $post): ?>
              <tr>
                <td><?php echo $post['id']; ?></td>
                <td><strong><?php echo e($post['title']); ?></strong></td>
                <td><?php echo e($post['category_name']); ?></td>
                <td>
                  <?php if ($post['status'] == 'published'): ?>
                    <span class="badge bg-success">Published</span>
                  <?php else: ?>
                    <span class="badge bg-secondary">Draft</span>
                  <?php endif; ?>
                </td>
                <td><?php echo $post['views']; ?></td>
                <td><?php echo date('M j, Y', strtotime($post['created_at'])); ?></td>
                <td>
                  <a href="editpost.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                  <a href="posts.php?del_id=<?php echo $post['id']; ?>" class="btn btn-sm btn-danger"
                     onclick="return confirm('Delete this lesson?')">Delete</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
