<?php
// create_task.php
require 'db.php';
require 'auth_check.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $due_date = $_POST['due_date'] ?: null;
    $status = in_array($_POST['status'] ?? '', ['pending','in_progress','completed']) ? $_POST['status'] : 'pending';

    if ($title === '') $errors[] = 'Tiêu đề là bắt buộc.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, description, due_date, status) VALUES (:uid, :title, :desc, :due, :status)");
        $stmt->execute([
            ':uid' => $_SESSION['user_id'],
            ':title' => $title,
            ':desc' => $description ?: null,
            ':due' => $due_date ?: null,
            ':status' => $status
        ]);
        header('Location: index.php');
        exit;
    }
}

require 'header.php';
?>
<h2>Thêm công việc</h2>

<?php if ($errors): ?>
  <div class="alert alert-danger">
    <?php foreach ($errors as $err) echo '<div>' . e($err) . '</div>'; ?>
  </div>
<?php endif; ?>

<form method="post">
  <div class="mb-3">
    <label class="form-label">Tiêu đề</label>
    <input name="title" class="form-control" required value="<?= e($_POST['title'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Mô tả</label>
    <textarea name="description" class="form-control"><?= e($_POST['description'] ?? '') ?></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Ngày hết hạn</label>
    <input name="due_date" type="date" class="form-control" value="<?= e($_POST['due_date'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Trạng thái</label>
    <select name="status" class="form-select">
      <option value="pending">Pending</option>
      <option value="in_progress">In progress</option>
      <option value="completed">Completed</option>
    </select>
  </div>
  <button class="btn btn-primary">Lưu</button>
  <a href="index.php" class="btn btn-secondary">Hủy</a>
</form>

<?php require 'footer.php'; ?>
