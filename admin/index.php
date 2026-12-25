<?php
require_once '../config/database.php';

$lessons   = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$subjects  = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$pending   = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='pending'")->fetchColumn();
$views     = $pdo->query("SELECT COALESCE(SUM(views),0) FROM posts")->fetchColumn();

$page = 'dashboard';
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <h1 class="h2 pb-2 mb-3 border-bottom"><i class="bi bi-speedometer2"></i> Dashboard Overview</h1>
    <div class="row g-3">
      <div class="col-md-3"><div class="card text-white bg-primary"><div class="card-body">
        <h3><?php echo $lessons; ?></h3><p class="mb-0">Lessons</p></div></div></div>
      <div class="col-md-3"><div class="card text-white bg-success"><div class="card-body">
        <h3><?php echo $subjects; ?></h3><p class="mb-0">Subjects</p></div></div></div>
      <div class="col-md-3"><div class="card text-dark bg-warning"><div class="card-body">
        <h3><?php echo $pending; ?></h3><p class="mb-0">Pending Questions</p></div></div></div>
      <div class="col-md-3"><div class="card text-white bg-info"><div class="card-body">
        <h3><?php echo $views; ?></h3><p class="mb-0">Total Views</p></div></div></div>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
