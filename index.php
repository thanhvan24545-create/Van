<?php
// index.php
require 'db.php';
require 'auth_check.php';

// xử lý filter và sort
$statusFilter = $_GET['status'] ?? '';
$sort = $_GET['sort'] ?? 'due_date_asc';

$where = " WHERE user_id = :uid ";
$params = [':uid' => $_SESSION['user_id']];

if (in_array($statusFilter, ['pending','in_progress','completed'])) {
    $where .= " AND status = :status ";
    $params[':status'] = $statusFilter;
}

$order = "ORDER BY due_date ASC, created_at DESC";
if ($sort === 'due_date_desc') $order = "ORDER BY due_date DESC, created_at DESC";
if ($sort === 'created_desc') $order = "ORDER BY created_at DESC";
if ($sort === 'created_asc') $order = "ORDER BY created_at ASC";

// lấy tasks
$stmt = $pdo->prepare("SELECT * FROM tasks {$where} {$order}");
$stmt->execute($params);
$tasks = $stmt->fetchAll();

require 'header.php';
?>
<h2>Dashboard</h2>

<div class="row mb-3">
  <div class="col-md-6">
    <form class="row g-2" method="get">
      <div class="col-auto">
        <select name="status" class="form-select">
          <option value="">Tất cả trạng thái</option>
          <option value="pending" <?= $statusFilter==='pending' ? 'selected' : '' ?>>Pending</option>
          <option value="in_progress" <?= $statusFilter==='in_progress' ? 'selected' : '' ?>>In progress</option>
          <option value="completed" <?= $statusFilter==='completed' ? 'selected' : '' ?>>Completed</option>
        </select>
      </div>
      <div class="col-auto">
        <select name="sort" class="form-select">
          <option value="due_date_asc" <?= $sort==='due_date_asc' ? 'selected' : '' ?>>Hạn (tăng dần)</option>
          <option value="due_date_desc" <?= $sort==='due_date_desc' ? 'selected' : '' ?>>Hạn (giảm dần)</option>
          <option value="created_desc" <?= $sort==='created_desc' ? 'selected' : '' ?>>Mới nhất</option>
          <option value="created_asc" <?= $sort==='created_asc' ? 'selected' : '' ?>>Cũ nhất</option>
        </select>
      </div>
      <div class="col-auto">
        <button class="btn btn-secondary">Áp dụng</button>
      </div>
    </form>
  </div>
  <div class="col-md-6 text-end">
    <a href="create_task.php" class="btn btn-success">+ Thêm công việc</a>
  </div>
</div>

<?php if (!$tasks): ?>
  <div class="alert alert-info">Không có công việc nào.</div>
<?php else: ?>
  <div class="list-group">
    <?php foreach ($tasks as $t): ?>
      <div class="list-group-item">
        <div class="d-flex w-100 justify-content-between">
          <h5 class="mb-1"><?= e($t['title']) ?></h5>
          <small>
            Hạn: <?= $t['due_date'] ? e($t['due_date']) : '—' ?> |
            Trạng thái: <strong><?= e($t['status']) ?></strong>
          </small>
        </div>
        <?php if ($t['description']): ?>
          <p class="mb-1"><?= nl2br(e($t['description'])) ?></p>
        <?php endif; ?>
        <small>
          <a href="edit_task.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-primary">Sửa</a>
          <a href="delete_task.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>

          <?php if ($t['status'] !== 'completed'): ?>
            <a href="edit_task.php?id=<?= $t['id'] ?>&mark=completed" class="btn btn-sm btn-success">Đánh dấu hoàn thành</a>
          <?php endif; ?>
        </small>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require 'footer.php'; ?>
