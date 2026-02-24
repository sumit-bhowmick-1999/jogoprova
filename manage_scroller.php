<?php 
include 'session_check.php';
include 'config.php'; // DB connection

// ---------- Delete Image ----------
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    // Fetch image name before delete (for file removal)
    $res = $conn->query("SELECT photoname FROM scrolltb WHERE id=$id");
    if ($res && $res->num_rows > 0) {
        $photo = $res->fetch_assoc()['photoname'];
        $path = "d/" . $photo;
        if (file_exists($path)) unlink($path);
    }

    // Delete record from DB
    $conn->query("DELETE FROM scrolltb WHERE id=$id");
    echo "<script>alert('Image deleted successfully!'); window.location.href='manage_scroller.php';</script>";
    exit();
}

// ---------- Dashboard Stats ----------
$totalImages = $conn->query("SELECT COUNT(*) AS total FROM scrolltb")->fetch_assoc()['total'];

// ---------- Pagination ----------
$limit = 8;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$totalRows = $conn->query("SELECT COUNT(*) AS total FROM scrolltb")->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

$images = $conn->query("SELECT * FROM scrolltb ORDER BY id DESC LIMIT $offset, $limit");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Scroller Images</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background: #f4f6f9; 
            font-family: 'Segoe UI', sans-serif; 
        }
        .dashboard-card { 
            border-radius: 12px; 
            padding: 20px; 
            color: white; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1); 
        }
        .card-1 { background: linear-gradient(45deg,#4facfe,#00f2fe); }
        table img { 
            width: 150px; 
            height: 100px; 
            object-fit: contain; 
            border-radius: 5px; 
            border: 2px solid #eee;
            transition: transform 0.3s;
        }
        table img:hover { transform: scale(1.05); }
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
        <a href="scroller.php" class="btn btn-success">+ Add New Image</a>
    </div>

    <!-- Dashboard -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="dashboard-card card-1">
                <h5>Total Uploaded Images</h5>
                <h2><?= $totalImages ?></h2>
            </div>
        </div>
    </div>

    <!-- Images Table -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Manage Scroller Images</h4>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="10%">ID</th>
                        <th width="20%">Image</th>
                        <th width="20%">File Name</th>
                        <th width="20%">Uploaded On</th>
                        <th width="20%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($images->num_rows > 0): ?>
                    <?php while($row = $images->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><img src="d/<?= htmlspecialchars($row['photoname']) ?>" alt="Image"></td>
                            <td><?= htmlspecialchars($row['photoname']) ?></td>
                            <td><?= date("d M Y h:i A", strtotime($row['created_at'])) ?></td>
                            <td>
                                <a href="edit_image.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this image?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No images uploaded yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <nav>
                <ul class="pagination justify-content-center">
                    <?php for($i=1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= ($i==$page)?'active':'' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
