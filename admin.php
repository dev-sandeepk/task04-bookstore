<?php
require_once 'config.php'; requireAdmin();

if (isset($_GET['del_book'])) {
    $id = (int)$_GET['del_book'];
    mysqli_query($conn, "DELETE FROM books WHERE id = $id");
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_book'])) {
    $stmt = mysqli_prepare($conn, 'INSERT INTO books (title, author, category, price, stock) VALUES (?,?,?,?,?)');
    mysqli_stmt_bind_param($stmt, 'sssdi', $_POST['title'], $_POST['author'], $_POST['category'], $_POST['price'], $_POST['stock']);
    mysqli_stmt_execute($stmt);
}

$totalUsers = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM users'))[0];
$totalBooks = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM books'))[0];
$totalOrders = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM orders'))[0];
$revenue = mysqli_fetch_row(mysqli_query($conn, 'SELECT COALESCE(SUM(total_price),0) FROM orders'))[0];
$books = mysqli_query($conn, 'SELECT * FROM books ORDER BY id DESC');
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Admin Panel | BookStore</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="style.css"></head>
<body>
<nav class="navbar navbar-dark navbar-custom"><div class="container">
  <a class="navbar-brand" href="admin.php">Admin Panel | BookStore</a>
  <div class="d-flex gap-2"><a href="index.php" class="btn btn-outline-light btn-sm">Storefront</a><a href="logout.php" class="btn btn-accent btn-sm">Logout</a></div>
</div></nav>
<main class="container my-4">
  <div class="row g-3 mb-4 text-center">
    <div class="col-md-3"><div class="card p-3 border-0 shadow-sm"><div class="small text-muted">Users</div><h3 class="fw-bold"><?= $totalUsers ?></h3></div></div>
    <div class="col-md-3"><div class="card p-3 border-0 shadow-sm"><div class="small text-muted">Books</div><h3 class="fw-bold"><?= $totalBooks ?></h3></div></div>
    <div class="col-md-3"><div class="card p-3 border-0 shadow-sm"><div class="small text-muted">Orders</div><h3 class="fw-bold"><?= $totalOrders ?></h3></div></div>
    <div class="col-md-3"><div class="card p-3 border-0 shadow-sm"><div class="small text-muted">Revenue</div><h3 class="fw-bold text-success">₹<?= number_format($revenue,2) ?></h3></div></div>
  </div>
  <div class="row g-4">
    <div class="col-lg-4"><div class="card p-3 border-0 shadow-sm rounded-4">
      <h5 class="fw-bold mb-3">Add Book</h5>
      <form method="POST"><input type="hidden" name="add_book" value="1">
        <input class="form-control mb-2" name="title" placeholder="Title" required>
        <input class="form-control mb-2" name="author" placeholder="Author" required>
        <input class="form-control mb-2" name="category" placeholder="Category" required>
        <input class="form-control mb-2" type="number" step="0.01" name="price" placeholder="Price" required>
        <input class="form-control mb-3" type="number" name="stock" placeholder="Stock" required>
        <button class="btn btn-accent w-100">Save Book</button>
      </form>
    </div></div>
    <div class="col-lg-8"><div class="card p-3 border-0 shadow-sm rounded-4">
      <h5 class="fw-bold mb-3">Manage Books</h5>
      <table class="table table-sm align-middle mb-0">
        <thead><tr><th>Title</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr></thead>
        <tbody><?php while ($b = mysqli_fetch_assoc($books)): ?>
          <tr><td><?= e($b['title']) ?></td><td><?= e($b['category']) ?></td><td>₹<?= number_format($b['price'],2) ?></td><td><?= (int)$b['stock'] ?></td>
          <td><a href="?del_book=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete book?')">Delete</a></td></tr>
        <?php endwhile; ?></tbody>
      </table>
    </div></div>
  </div>
</main></body></html>
