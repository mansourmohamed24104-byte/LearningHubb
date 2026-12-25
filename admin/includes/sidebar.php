<?php $page = $page ?? ''; ?>
<nav class="col-md-3 col-lg-2 bg-white border-end min-vh-100">
  <div class="pt-3">
    <h6 class="px-3 mt-4 mb-1 text-muted text-uppercase">Main Menu</h6>
    <ul class="nav flex-column">
      <li class="nav-item"><a class="nav-link <?php echo $page=='dashboard'?'active':''; ?>" href="index.php"><i class="bi bi-house-door"></i> Dashboard</a></li>
    </ul>
    <h6 class="px-3 mt-4 mb-1 text-muted text-uppercase">Content</h6>
    <ul class="nav flex-column">
      <li class="nav-item"><a class="nav-link <?php echo $page=='posts'?'active':''; ?>" href="posts.php"><i class="bi bi-journal-text"></i> Lessons</a></li>
      <li class="nav-item"><a class="nav-link <?php echo $page=='categories'?'active':''; ?>" href="categories.php"><i class="bi bi-book"></i> Subjects</a></li>
      <li class="nav-item"><a class="nav-link <?php echo $page=='comments'?'active':''; ?>" href="comments.php"><i class="bi bi-chat-dots"></i> Questions</a></li>
    </ul>
    <h6 class="px-3 mt-4 mb-1 text-muted text-uppercase">Other</h6>
    <ul class="nav flex-column">
      <li class="nav-item"><a class="nav-link" href="../index.php" target="_blank"><i class="bi bi-globe"></i> View Site</a></li>
    </ul>
  </div>
</nav>
