<?php include 'session_check.php'; ?>
<?php
include 'config.php'; // DB connection

// ---------- Dashboard Stats ----------
$totalPayments = $conn->query("SELECT COUNT(*) as total FROM payments")->fetch_assoc()['total'];
$totalSuccess  = $conn->query("SELECT COUNT(*) as c FROM payments WHERE status='success'")->fetch_assoc()['c'];
$totalFailed   = $conn->query("SELECT COUNT(*) as c FROM payments WHERE status='failed'")->fetch_assoc()['c'];
$totalAmount   = $conn->query("SELECT SUM(amount) as s FROM payments WHERE status='success'")->fetch_assoc()['s'] ?? 0;

// ---------- Pagination for main table ----------
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$totalRows = $conn->query("SELECT COUNT(*) as total FROM payments")->fetch_assoc()['total'];
$totalPages = $totalRows > 0 ? ceil($totalRows / $limit) : 1;

// Fetch payments for table with book name
$offset_i = (int)$offset;
$limit_i  = (int)$limit;
$paymentsQuery = "SELECT p.*, b.book_name, b.photoname 
                  FROM payments p 
                  LEFT JOIN booktb b ON p.book_id = b.id 
                  ORDER BY p.id DESC 
                  LIMIT $offset_i, $limit_i";
$payments = $conn->query($paymentsQuery);

// ---------- Search by Email + Phone (prepared) ----------
$searchResults = [];
$error = null;
$searchEmail = '';
$searchPhone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['phone'])) {
    $searchEmail = trim($_POST['email']);
    $searchPhone = trim($_POST['phone']);

    if ($searchEmail === '' || $searchPhone === '') {
        $error = "Please enter both Email and Phone.";
    } else {
        $stmt = $conn->prepare("SELECT p.*, b.book_name, b.photoname 
                                FROM payments p 
                                LEFT JOIN booktb b ON p.book_id = b.id 
                                WHERE p.email = ? AND p.phone = ? 
                                ORDER BY p.created_at DESC");
        if ($stmt) {
            $stmt->bind_param('ss', $searchEmail, $searchPhone);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($r = $res->fetch_assoc()) {
                $searchResults[] = $r;
            }
            if (count($searchResults) === 0) {
                $error = "No matching records found for that Email & Phone.";
            }
            $stmt->close();
        } else {
            $error = "Database error (prepare failed).";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Find Payments — Card View</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .dashboard-card { border-radius: 12px; padding: 18px; color: white; box-shadow: 0 6px 22px rgba(12,38,63,0.08); }
        .card-1 { background: linear-gradient(45deg,#4facfe,#00f2fe); }
        .card-2 { background: linear-gradient(45deg,#43e97b,#38f9d7); }
        .card-3 { background: linear-gradient(45deg,#fa709a,#fee140); color:#333; }
        .card-4 { background: linear-gradient(45deg,#667eea,#764ba2); }

        /* Premium payment/result cards */
        .premium-card { border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(18,35,63,0.08); transition: transform .18s, box-shadow .18s; }
        .premium-card:hover { transform: translateY(-6px); box-shadow: 0 18px 45px rgba(12,38,63,0.12); }
        .premium-card .card-header { color: #fff; font-weight: 600; background: linear-gradient(90deg,#283c86 0%, #45a247 100%); }
        .premium-card .book-img { width:82px; height:110px; object-fit:cover; border-radius:6px; border:1px solid #eee; }
        .small-muted { color:#6c757d; font-size:0.9rem; }
        .text-compact { font-size:0.95rem; }
        .status-badge { padding: .45rem .6rem; border-radius: 8px; font-weight:600; }
        @media (max-width:575px) {
            .book-img { width:70px; height:90px; }
        }
    </style>
</head>
<body>
    <a href="dashboard.php" 
   style="display:inline-block; padding:10px 20px; background:#007BFF; color:#fff; text-decoration:none; 
          border-radius:6px; font-family:Arial, sans-serif; font-size:14px; font-weight:bold; 
          box-shadow:0 3px 6px rgba(0,0,0,0.2); transition:0.3s;">
  ⬅ Back 
</a>

<div class="container my-4">

    <!-- Search Card -->
    <div class="card premium-card mb-4">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Find Order(s) by Email & Phone</h5>         
            </div>
        </div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-sm-5">
                    <input type="email" name="email" class="form-control" placeholder="Email" required value="<?= htmlspecialchars($searchEmail) ?>">
                </div>
                <div class="col-sm-5">
                    <input type="text" name="phone" class="form-control" placeholder="Phone" required value="<?= htmlspecialchars($searchPhone) ?>">
                </div>
                <div class="col-sm-2 d-grid">
                    <button type="submit" class="btn btn-success">Search</button>
                </div>
            </form>
            <?php if ($error): ?>
                <div class="mt-3">
                    <div class="alert alert-danger mb-0"><?= htmlspecialchars($error) ?></div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Search Results (cards) -->
    <?php if (count($searchResults) > 0): ?>
        <div class="mb-3">
            <h6 class="mb-3">Found <?= count($searchResults) ?> record<?= count($searchResults) > 1 ? 's' : '' ?> for <strong><?= htmlspecialchars($searchEmail) ?></strong> • <small class="text-muted"><?= htmlspecialchars($searchPhone) ?></small></h6>
            <div class="row">
                <?php foreach ($searchResults as $row): ?>
                    <div class="col-12 col-md-6 col-lg-4 mb-4">
                        <div class="card premium-card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(45deg,#3a7bd5,#00d2ff);">
                                <div class="text-white text-truncate" style="max-width:70%;">
                                    <?= htmlspecialchars($row['book_name'] ?? 'Unknown Book') ?>
                                </div>
                                <div>
                                    <?php if (isset($row['status']) && $row['status']=='success'): ?>
                                        <span class="status-badge bg-success">Success</span>
                                    <?php else: ?>
                                        <span class="status-badge bg-danger">Failed</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <?php if (!empty($row['photoname']) && file_exists(__DIR__ . '/d/' . $row['photoname'])): ?>
                                            <img src="d/<?= htmlspecialchars($row['photoname']) ?>" alt="book" class="book-img">
                                        <?php else: ?>
                                            <div class="book-img d-flex align-items-center justify-content-center" style="background:#f7f7f9;color:#6c757d;">
                                                <small>No Image</small>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 text-compact"><?= htmlspecialchars($row['username']) ?></h6>
                                        <p class="mb-1 small-muted"><?= htmlspecialchars($row['email']) ?> • <?= htmlspecialchars($row['phone']) ?></p>
                                        <p class="mb-1" style="max-height:48px;overflow:hidden;text-overflow:ellipsis;"><?= nl2br(htmlspecialchars($row['address'])) ?></p>
                                    </div>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-between text-compact">
                                    <div>
                                        <div class="small-muted">Qty</div>
                                        <div><strong><?= (int)$row['quantity'] ?></strong></div>
                                    </div>

                                    <div>
                                        <div class="small-muted">Amount</div>
                                        <div><strong>₹<?= number_format($row['amount'],2) ?></strong></div>
                                    </div>

                                    <div style="max-width:35%;">
                                        <div class="small-muted">Txn ID</div>
                                        <div class="text-break"><small><?= htmlspecialchars($row['razorpay_payment_id']) ?></small></div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer d-flex justify-content-between align-items-center small-muted">
                                <div><?= date("d M Y H:i", strtotime($row['created_at'])) ?></div>
                                <div><small>ID: <?= (int)$row['id'] ?></small></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Dashboard -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="dashboard-card card-1">
                <h6 class="mb-1">Total Payments</h6>
                <h3 class="mb-0"><?= (int)$totalPayments ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card card-2">
                <h6 class="mb-1">Success</h6>
                <h3 class="mb-0"><?= (int)$totalSuccess ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card card-3">
                <h6 class="mb-1">Failed</h6>
                <h3 class="mb-0"><?= (int)$totalFailed ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card card-4">
                <h6 class="mb-1">Total Amount</h6>
                <h3 class="mb-0">₹<?= number_format($totalAmount,2) ?></h3>
            </div>
        </div>
    </div>

    <!-- Full Payments Table (keeps existing table below) -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Payments Table</h4>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Book</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Qty</th>
                        <th>Amount</th>
                        <th>Transaction ID</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $payments->fetch_assoc()): ?>
                    <tr>
                        <td><?= (int)$row['id'] ?></td>
                        <td><?= htmlspecialchars($row['book_name'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['address']) ?></td>
                        <td><?= (int)$row['quantity'] ?></td>
                        <td>₹<?= number_format($row['amount'],2) ?></td>
                        <td><?= htmlspecialchars($row['razorpay_payment_id']) ?></td>
                        <td>
                            <?php if($row['status']=='success'): ?>
                                <span class="badge bg-success">Success</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Failed</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date("d M Y H:i", strtotime($row['created_at'])) ?></td>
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
