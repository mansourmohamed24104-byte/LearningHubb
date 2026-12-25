<?php
require_once '../config/database.php';

$message = '';
$message_type = 'success';

// ADD
if (isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    if ($name == '') {
        $message = "Subject name is required!";
        $message_type = "danger";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            $stmt->execute([$name, $description]);
            header("Location: categories.php?msg=Subject added successfully!");
            exit();
        } catch (PDOException $ex) {
            $message = "This subject already exists!";
            $message_type = "danger";
        }
    }
}

// UPDATE
if (isset($_POST['update_category'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $edit_id = (int)$_GET['edit_id'];
    if ($name == '') {
        $message = "Subject name is required!";
        $message_type = "danger";
    } else {
        $stmt = $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
        $stmt->execute([$name, $description, $edit_id]);
        header("Location: categories.php?msg=Subject updated successfully!");
        exit();
    }
}

// DELETE
if (isset($_GET['del_id'])) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([(int)$_GET['del_id']]);
    header("Location: categories.php?msg=Subject deleted!");
    exit();
}

// EDIT (load the row)
$edit = null;
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([(int)$_GET['edit_id']]);
    $edit = $stmt->fetch();
}

if (isset($_GET['msg'])) { $message = $_GET['msg']; }

// READ
$categories = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC")->fetchAll();

$page = 'categories';
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <h1 class="h2 pb-2 mb-3 border-bottom"><i class="bi bi-book"></i> Subjects Management</h1>

    <?php if ($message): ?>
      <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
        <?php echo e($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="card mb-4">
      <div class="card-header"><?php echo $edit ? 'Edit Subject' : 'Add New Subject'; ?></div>
      <div class="card-body">
        <form method="POST" class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Subject Name *</label>
            <input type="text" class="form-control" name="name" value="<?php echo e($edit['name'] ?? ''); ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Description</label>
            <input type="text" class="form-control" name="description" value="<?php echo e($edit['description'] ?? ''); ?>">
          </div>
          <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <?php if ($edit): ?>
              <button type="submit" class="btn btn-warning w-100" name="update_category">Update</button>
            <?php else: ?>
              <button type="submit" class="btn btn-primary w-100" name="add_category">Add</button>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header">All Subjects</div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead><tr><th>ID</th><th>Name</th><th>Description</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach ($categories as $c): ?>
              <tr>
                <td><?php echo $c['id']; ?></td>
                <td><?php echo e($c['name']); ?></td>
                <td><?php echo e($c['description']); ?></td>
                <td><?php echo $c['created_at']; ?></td>
                <td>
                  <a href="categories.php?edit_id=<?php echo $c['id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i> Edit</a>
                  <a href="categories.php?del_id=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger"
                     onclick="return confirm('Delete this subject and all its lessons?')"><i class="bi bi-trash"></i> Delete</a>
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
