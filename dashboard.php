<?php
require_once 'config.php'; requireLogin();
$uid = $_SESSION['uid'];
$orders = mysqli_query($conn, "SELECT o.*, b.title FROM orders o JOIN books b ON o.book_id = b.id WHERE o.user_id = $uid ORDER BY o.id DESC");
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Dashboard | BookStore</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="style.css"></head>
<body>
<nav class="navbar navbar-dark navbar-custom"><div class="container">
  <a class="navbar-brand" href="index.php">BookStore</a>
  <div class="d-flex gap-2">
    <a href="index.php" class="btn btn-outline-light btn-sm">Browse Books</a>
    <a href="logout.php" class="btn btn-accent btn-sm">Logout</a>
  </div>
</div></nav>
<main class="container my-4">
  <h4 class="fw-bold mb-3">Welcome, <?= e($_SESSION['name']) ?> — My Orders</h4>
  <div class="card border-0 shadow-sm rounded-4 p-3"><table class="table mb-0">
    <thead><tr><th>#</th><th>Book</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
    <tbody><?php while ($o = mysqli_fetch_assoc($orders)): ?>
      <tr><td><?= (int)$o['id'] ?></td><td><?= e($o['title']) ?></td><td>₹<?= number_format($o['total_price'],2) ?></td><td><span class="badge bg-info"><?= e($o['status']) ?></span></td><td><?= e($o['created_at']) ?></td></tr>
    <?php endwhile; ?></tbody>
  </table></div>
</main></body></html>
