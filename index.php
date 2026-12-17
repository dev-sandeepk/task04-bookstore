<?php
require_once 'config.php';

// Handle Place Order
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_book_id'])) {
    requireLogin();
    $bookId = (int) $_POST['order_book_id'];
    $stmt = mysqli_prepare($conn, 'SELECT price, stock FROM books WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $bookId);
    mysqli_stmt_execute($stmt);
    $book = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($book && $book['stock'] > 0) {
        $ins = mysqli_prepare($conn, 'INSERT INTO orders (user_id, book_id, quantity, total_price) VALUES (?, ?, 1, ?)');
        mysqli_stmt_bind_param($ins, 'iid', $_SESSION['uid'], $bookId, $book['price']);
        mysqli_stmt_execute($ins);
        mysqli_query($conn, "UPDATE books SET stock = stock - 1 WHERE id = $bookId");
        $msg = 'Order placed successfully!';
    }
}

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 4;
$offset = ($page - 1) * $limit;

$where = '1=1';
$params = [];
$types = '';
if ($search !== '') { $where .= ' AND (title LIKE ? OR author LIKE ?)'; $like = "%$search%"; $params[] = $like; $params[] = $like; $types .= 'ss'; }
if ($category !== '') { $where .= ' AND category = ?'; $params[] = $category; $types .= 's'; }

$countStmt = mysqli_prepare($conn, "SELECT COUNT(*) AS cnt FROM books WHERE $where");
if ($types) mysqli_stmt_bind_param($countStmt, $types, ...$params);
mysqli_stmt_execute($countStmt);
$total = mysqli_fetch_assoc(mysqli_stmt_get_result($countStmt))['cnt'];
$totalPages = max(1, ceil($total / $limit));

$sql = "SELECT * FROM books WHERE $where ORDER BY id DESC LIMIT $limit OFFSET $offset";
$stmt = mysqli_prepare($conn, $sql);
if ($types) mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$books = mysqli_stmt_get_result($stmt);
$cats = mysqli_query($conn, 'SELECT DISTINCT category FROM books');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Bookstore | Sandeep Kumar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-dark navbar-custom">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="index.php">BookStore | Sandeep Kumar</a>
    <div class="d-flex gap-2">
      <?php if (isset($_SESSION['uid'])): ?>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
        <?php if ($_SESSION['role'] === 'admin'): ?><a href="admin.php" class="btn btn-accent btn-sm">Admin Panel</a><?php endif; ?>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-accent btn-sm">Login / Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<main class="container my-4 flex-grow-1">
  <?php if ($msg): ?><div class="alert alert-success py-2 small"><?= e($msg) ?></div><?php endif; ?>
  <form class="row g-2 mb-4" method="GET">
    <div class="col-md-5"><input type="text" name="search" class="form-control" placeholder="Search title or author..." value="<?= e($search) ?>"></div>
    <div class="col-md-4">
      <select name="category" class="form-select">
        <option value="">All Categories</option>
        <?php while ($c = mysqli_fetch_assoc($cats)): ?>
          <option value="<?= e($c['category']) ?>" <?= $category === $c['category'] ? 'selected' : '' ?>><?= e($c['category']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-3 d-grid"><button class="btn btn-accent">Filter Books</button></div>
  </form>

  <div class="row g-3">
    <?php while ($b = mysqli_fetch_assoc($books)): ?>
      <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
          <div class="d-flex justify-content-between">
            <h5 class="fw-bold mb-1"><?= e($b['title']) ?></h5>
            <span class="badge bg-secondary"><?= e($b['category']) ?></span>
          </div>
          <p class="text-muted small mb-2">by <?= e($b['author']) ?></p>
          <div class="d-flex justify-content-between align-items-center mt-auto">
            <span class="fw-bold text-success">₹<?= number_format($b['price'], 2) ?> (Stock: <?= (int)$b['stock'] ?>)</span>
            <form method="POST">
              <input type="hidden" name="order_book_id" value="<?= (int)$b['id'] ?>">
              <button class="btn btn-sm btn-accent" <?= $b['stock'] < 1 ? 'disabled' : '' ?>>Order Now</button>
            </form>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <nav class="mt-4">
    <ul class="pagination justify-content-center">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
          <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</main>

<footer class="footer-custom py-3 text-center small mt-auto">
  Sandeep Kumar &bull; Government Engineering College, Siwan &bull;
  <a href="mailto:sandeepk572y@gmail.com">Email</a> &bull;
  <a href="https://github.com/dev-sandeepk/" target="_blank">GitHub</a> &bull;
  <a href="https://www.linkedin.com/in/sandeep-kumar-24673036a/" target="_blank">LinkedIn</a>
</footer>
</body>
</html>
