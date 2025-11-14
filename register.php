<?php
// register.php
require 'db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $email = trim($_POST['email'] ?? '');

    if ($username === '' || $password === '') {
        $errors[] = 'Username và mật khẩu là bắt buộc.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Mật khẩu phải >= 6 ký tự.';
    }

    if (empty($errors)) {
        // kiểm tra username/email tồn tại
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR (email IS NOT NULL AND email = :email)");
        $stmt->execute([':username' => $username, ':email' => $email ?: null]);
        $exists = $stmt->fetch();
        if ($exists) {
            $errors[] = 'Username hoặc email đã tồn tại.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, email) VALUES (:username, :password, :email)");
            $stmt->execute([':username' => $username, ':password' => $hash, ':email' => $email ?: null]);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}

require 'header.php';
?>
<h2>Đăng ký</h2>

<?php if ($errors): ?>
  <div class="alert alert-danger">
    <?php foreach ($errors as $err) echo '<div>' . e($err) . '</div>'; ?>
  </div>
<?php endif; ?>

<form method="post">
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input name="username" class="form-control" required value="<?= e($_POST['username'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Email (tùy chọn)</label>
    <input name="email" type="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Mật khẩu</label>
    <input name="password" type="password" class="form-control" required>
  </div>
  <button class="btn btn-primary">Đăng ký</button>
</form>

<?php require 'footer.php'; ?>
