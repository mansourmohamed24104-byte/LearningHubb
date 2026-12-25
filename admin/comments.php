<?php
require_once '../config/database.php';

// Approve / Reject / Delete
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action == 'approve') {
        $pdo->prepare("UPDATE comments SET status='approved' WHERE id=?")->execute([$id]);
    } elseif ($action == 'reject') {
        $pdo->prepare("UPDATE comments SET status='rejected' WHERE id=?")->execute([$id]);
    } elseif ($action == 'delete') {
        $pdo->prepare("DELETE FROM comments WHERE id=?")->execute([$id]);
    }
    header("Location: comments.php");
    exit();
}

$comments = $pdo->query("SELECT comments.*, posts.title AS lesson
                         FROM comments JOIN posts ON comments.post_id = posts.id
                         ORDER BY comments.created_at DESC")->fetchAll();

$total    = count($comments);
$pending  = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='pending'")->fetchColumn();
$approved = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='approved'")->fetchColumn();
$rejected = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='rejected'")->fetchColumn();

$page = 'comments';
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <h1 class="h2 pb-2 mb-3 border-bottom"><i class="bi bi-chat-dots"></i> Student Questions</h1>

    <div class="card">
      <div class="card-header">All Questions</div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead><tr><th>ID</th><th>Student</th><th>Lesson</th><th>Question</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach ($comments as $c): ?>
              <tr>
                <td><?php echo $c['id']; ?></td>
                <td><?php echo e($c['name']); ?></td>
                <td><?php echo e($c['lesson']); ?></td>
                <td><?php echo e($c['comment']); ?></td>
                <td>
                  <?php if ($c['status'] == 'approved'): ?>
                    <span class="badge bg-success">Approved</span>
                  <?php elseif ($c['status'] == 'pending'): ?>
                    <span class="badge bg-warning text-dark">Pending</span>
                  <?php else: ?>
                    <span class="badge bg-danger">Rejected</span>
                  <?php endif; ?>
                </td>
                <td><?php echo date('M j, Y', strtotime($c['created_at'])); ?></td>
                <td>
                  <?php if ($c['status'] != 'approved'): ?>
                    <a href="comments.php?action=approve&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-success">Approve</a>
                  <?php endif; ?>
                  <?php if ($c['status'] != 'rejected'): ?>
                    <a href="comments.php?action=reject&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-warning">Reject</a>
                  <?php endif; ?>
                  <a href="comments.php?action=delete&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger"
                     onclick="return confirm('Delete this question?')">Delete</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="row mt-4 g-3">
      <div class="col-md-3"><div class="card text-white bg-primary"><div class="card-body"><h4><?php echo $total; ?></h4><p class="mb-0">Total</p></div></div></div>
      <div class="col-md-3"><div class="card text-dark bg-warning"><div class="card-body"><h4><?php echo $pending; ?></h4><p class="mb-0">Pending</p></div></div></div>
      <div class="col-md-3"><div class="card text-white bg-success"><div class="card-body"><h4><?php echo $approved; ?></h4><p class="mb-0">Approved</p></div></div></div>
      <div class="col-md-3"><div class="card text-white bg-danger"><div class="card-body"><h4><?php echo $rejected; ?></h4><p class="mb-0">Rejected</p></div></div></div>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
