<?php include 'session_check.php'; ?>
<?php
include 'config.php'; // DB connection

// ---------- Delete Book ----------
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM booktb WHERE id=$id");
    echo "<script>alert('Book deleted successfully!'); window.location.href='manage_books.php';</script>";
    exit();
}

// ---------- Dashboard Stats ----------
$totalBooks   = $conn->query("SELECT COUNT(*) as total FROM booktb")->fetch_assoc()['total'];
$totalStock   = $conn->query("SELECT SUM(stock) as stock FROM booktb")->fetch_assoc()['stock'] ?? 0;
$categories   = $conn->query("SELECT COUNT(DISTINCT book_category) as cat FROM booktb")->fetch_assoc()['cat'];
$outOfStock   = $conn->query("SELECT COUNT(*) as oos FROM booktb WHERE stock=0")->fetch_assoc()['oos'];

// ---------- Pagination ----------
$limit = 8;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$totalRows = $conn->query("SELECT COUNT(*) as total FROM booktb")->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

$books = $conn->query("SELECT * FROM booktb ORDER BY id DESC LIMIT $offset,$limit");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .dashboard-card { border-radius: 12px; padding: 20px; color: white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .card-1 { background: linear-gradient(45deg,#4facfe,#00f2fe); }
        .card-2 { background: linear-gradient(45deg,#43e97b,#38f9d7); }
        .card-3 { background: linear-gradient(45deg,#fa709a,#fee140); }
        .card-4 { background: linear-gradient(45deg,#667eea,#764ba2); }
        table img { width: 60px; height: 80px; object-fit: cover; border-radius: 5px; }
         .btn { border-radius: 6px; }
        .top-btns {
            display:flex; 
            justify-content:space-between; 
            align-items:center; 
            margin-bottom:20px;
        }
        .back-btn {
            display:inline-block; 
            padding:10px 20px; 
            background:#007BFF; 
            color:#fff; 
            text-decoration:none; 
            border-radius:6px; 
            font-weight:bold; 
            box-shadow:0 3px 6px rgba(0,0,0,0.2); 
            transition:0.3s;
        }
        .back-btn:hover { background:#0056b3; }
    </style>
</head>
<body>
    
<div class="container mt-4">

  <div class="top-btns">
        <a href="dashboard.php" class="back-btn">⬅ Back</a>
        <a href="insert.php" class="btn btn-success">+ Add New Book</a>
    </div>

    <!-- Dashboard -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="dashboard-card card-1">
                <h5>Published Books</h5>
                <h2><?= $totalBooks ?></h2>
            </div>
        </div>
        
      
        <div class="col-md-3">
            <div class="dashboard-card card-4">
                <h5>Item Out of Stock</h5>
                <h2><?= $outOfStock ?></h2>
            </div>
        </div>
    </div>

    <!-- Books Table -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Manage Books</h4>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Book Name</th>
                        <th>Author</th>
                        
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $books->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><img src="d/<?= $row['photoname'] ?>" alt=""></td>
                        <td><?= htmlspecialchars($row['book_name']) ?></td>
                        <td><?= htmlspecialchars($row['author_name']) ?></td>
                       
                        <td>₹<?= number_format($row['price'],2) ?></td>
                        <td><?= $row['stock'] ?></td>
                        <td><?= substr($row['description'],0,40) ?>...</td>
                        <td>
                            <a href="edit_book.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this book?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <nav>
                <ul class="pagination justify-content-center">
                    <?php for($i=1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= ($i==$page)?'active':'' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
    </div>
</div>
</body>
</html>
