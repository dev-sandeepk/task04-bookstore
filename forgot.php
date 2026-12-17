<?php
require_once 'config.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $newPass = password_hash($_POST['new_password'] ?? '', PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, 'UPDATE users SET password = ? WHERE email = ?');
    mysqli_stmt_bind_param($stmt, 'ss', $newPass, $email);
    mysqli_stmt_execute($stmt);
    $msg = 'If the email exists, the password has been reset. <a href="login.php">Login</a>';
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Forgot Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="style.css"></head>
<body class="container py-5"><div class="card p-4 mx-auto border-0 shadow-sm rounded-4" style="max-width:420px;">
  <h4 class="fw-bold mb-3">Reset Password</h4>
  <?php if ($msg): ?><div class="alert alert-info py-2 small"><?= $msg ?></div><?php endif; ?>
  <form method="POST">
    <input class="form-control mb-3" type="email" name="email" placeholder="Registered Email" required>
    <input class="form-control mb-3" type="password" name="new_password" placeholder="New Password" required>
    <button class="btn btn-accent w-100">Reset</button>
  </form>
</div></body></html>
