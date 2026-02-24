<?php include 'session_check.php'; ?>
<?php
include 'config.php'; // DB connection

// ---------- Delete PDF ----------
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    // Get file name to delete from folder
    $fileQuery = $conn->query("SELECT pdf_name FROM journaltb WHERE id=$id");
    if ($fileQuery->num_rows > 0) {
        $file = $fileQuery->fetch_assoc()['pdf_name'];
        $filePath = "uploads_pdf/" . $file;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    $conn->query("DELETE FROM journaltb WHERE id=$id");
    echo "<script>alert('PDF deleted successfully!'); window.location.href='manage_journal.php';</script>";
    exit();
}

// ---------- Dashboard Stats ----------
$totalPDFs = $conn->query("SELECT COUNT(*) as total FROM journaltb")->fetch_assoc()['total'];

// ---------- Pagination ----------
$limit = 8;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$totalRows = $conn->query("SELECT COUNT(*) as total FROM journaltb")->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

$pdfs = $conn->query("SELECT * FROM journaltb ORDER BY id DESC LIMIT $offset, $limit");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Journals (PDFs)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #eef2f3, #8e9eab);
            font-family: "Poppins", sans-serif;
        }
        .dashboard-card {
            border-radius: 12px; padding: 20px; color: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .card-1 { background: linear-gradient(45deg,#4facfe,#00f2fe); }
        .btn { border-radius: 6px; }
        .top-btns {
            display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;
        }
        .back-btn {
            display:inline-block; padding:10px 20px; background:#007BFF; color:#fff;
            text-decoration:none; border-radius:6px; font-weight:bold;
            box-shadow:0 3px 6px rgba(0,0,0,0.2); transition:0.3s;
        }
        .back-btn:hover { background:#0056b3; }
        td a.btn-sm { margin-right: 6px; }

        /* --- PDF thumbnail --- */
        .pdf-thumb {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .pdf-thumb img {
            width: 45px;
            height: 55px;
            object-fit: contain;
            border-radius: 6px;
            background: #f8f9fa;
            padding: 6px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .pdf-desc {
            font-weight: 500;
            color: #333;
        }
    </style>
</head>
<body>

<div class="container mt-4">

    <div class="top-btns">
        <a href="dashboard.php" class="back-btn">⬅ Back</a>
        <a href="journal.php" class="btn btn-success">+ Add New PDF</a>
    </div>

    <!-- Dashboard -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="dashboard-card card-1 text-center">
                <h5>Total PDFs Uploaded</h5>
                <h2><?= $totalPDFs ?></h2>
            </div>
        </div>
    </div>

    <!-- PDF Table -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Manage Uploaded PDFs</h4>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width:5%;">ID</th>
                        <th style="width:45%;">PDF Preview & Description</th>
                        <th style="width:25%;">File Name</th>
                        <th style="width:15%;">Uploaded On</th>
                        <th style="width:10%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($pdfs->num_rows > 0): ?>
                    <?php while($row = $pdfs->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td>
                                <div class="pdf-thumb">
                                    <img src="https://cdn-icons-png.flaticon.com/512/337/337946.png" alt="PDF Icon">
                                    <span class="pdf-desc"><?= htmlspecialchars($row['pdf_description']) ?></span>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($row['pdf_name']) ?></td>
                            <td><?= date("d M Y, h:i A", strtotime($row['uploaded_on'])) ?></td>
                           <td>
    <a href="uploads_pdf/<?= urlencode($row['pdf_name']) ?>" target="_blank" class="btn btn-primary btn-sm">
        View
    </a>
    <a href="?delete=<?= $row['id'] ?>" 
       onclick="return confirm('Are you sure you want to delete this PDF?');" 
       class="btn btn-danger btn-sm">
       Delete
    </a>
</td>

                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted">No PDFs found.</td></tr>
                <?php endif; ?>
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
