<?php
require_once 'config.php';
$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'login';
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($action === 'register') {
        $name = trim($_POST['full_name'] ?? '');
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, 'INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $hash);
        $success = mysqli_stmt_execute($stmt) ? 'Registered! Please login.' : '';
        if (!$success) $error = 'Email already exists.';
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT * FROM users WHERE email = ?');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $u = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($u && password_verify($pass, $u['password'])) {
            $_SESSION['uid'] = $u['id']; $_SESSION['name'] = $u['full_name']; $_SESSION['role'] = $u['role'];
            header('Location: ' . ($u['role'] === 'admin' ? 'admin.php' : 'dashboard.php')); exit;
        }
        $error = 'Invalid credentials.';
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Login | BookStore</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="style.css"></head>
<body class="container py-5">
  <div class="row justify-content-center g-4">
    <div class="col-md-5"><div class="card p-4 border-0 shadow-sm rounded-4">
      <h4 class="fw-bold mb-3">Login</h4>
      <?php if ($error): ?><div class="alert alert-danger py-2 small"><?= e($error) ?></div><?php endif; ?>
      <?php if ($success): ?><div class="alert alert-success py-2 small"><?= e($success) ?></div><?php endif; ?>
      <form method="POST"><input type="hidden" name="action" value="login">
        <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
        <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
        <button class="btn btn-accent w-100 mb-2">Sign In</button>
        <a href="forgot.php" class="small">Forgot password?</a>
      </form>
    </div></div>
    <div class="col-md-5"><div class="card p-4 border-0 shadow-sm rounded-4">
      <h4 class="fw-bold mb-3">Register</h4>
      <form method="POST"><input type="hidden" name="action" value="register">
        <input class="form-control mb-3" type="text" name="full_name" placeholder="Full Name" required>
        <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
        <input class="form-control mb-3" type="password" name="password" placeholder="Password (min 6)" required>
        <button class="btn btn-dark w-100">Create Account</button>
      </form>
    </div></div>
  </div>
</body></html>
