<?php
// edit_task.php
require 'db.php';
require 'auth_check.php';

$id = intval($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = :id AND user_id = :uid");
$stmt->execute([':id' => $id, ':uid' => $_SESSION['user_id']]);
$task = $stmt->fetch();

if (!$task) {
    header('Location: index.php');
    exit;
}

// nếu có mark=completed (quick action)
if (isset($_GET['mark']) && $_GET['mark'] === 'completed') {
    $u = $pdo->prepare("UPDATE tasks SET status = 'completed' WHERE id = :id AND user_id = :uid");
    $u->execute([':id' => $id, ':uid' => $_SESSION['user_id']]);
    header('Location: index.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $due_date = $_POST['due_date'] ?: null;
    $status = in_array($_POST['status'] ?? '', ['pending','in_progress','completed']) ? $_POST['status'] : 'pending';

    if ($title === '') $errors[] = 'Tiêu đề là bắt buộc.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE tasks SET title = :title, description = :desc, due_date = :due, status = :status WHERE id = :id AND user_id = :uid");
        $stmt->execute([
            ':title' => $title,
            ':desc' => $description ?: null,
            ':due' => $due_date ?: null,
            ':status' => $status,
            ':id' => $id,
            ':uid' => $_SESSION['user_id']
        ]);
        header('Location: index.php');
        exit;
    }
}

require 'header.php';
?>
<h2>Sửa công việc</h2>

<?php if ($errors): ?>
  <div class="alert alert-danger">
    <?php foreach ($errors as $err) echo '<div>' . e($err) . '</div>'; ?>
  </div>
<?php endif; ?>

<form method="post">
  <div class="mb-3">
    <label class="form-label">Tiêu đề</label>
    <input name="title" class="form-control" required value="<?= e($_POST['title'] ?? $task['title']) ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Mô tả</label>
    <textarea name="description" class="form-control"><?= e($_POST['description'] ?? $task['description']) ?></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Ngày hết hạn</label>
    <input name="due_date" type="date" class="form-control" value="<?= e($_POST['due_date'] ?? $task['due_date']) ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Trạng thái</label>
    <select name="status" class="form-select">
      <option value="pending" <?= ($task['status']==='pending') ? 'selected' : '' ?>>Pending</option>
      <option value="in_progress" <?= ($task['status']==='in_progress') ? 'selected' : '' ?>>In progress</option>
      <option value="completed" <?= ($task['status']==='completed') ? 'selected' : '' ?>>Completed</option>
    </select>
  </div>
  <button class="btn btn-primary">Lưu</button>
  <a href="index.php" class="btn btn-secondary">Hủy</a>
</form>

<?php require 'footer.php'; ?>
