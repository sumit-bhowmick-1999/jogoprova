<?php include 'session_check.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <style>
    body {
      margin: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #1d2b64, #f8cdda);
      color: #fff;
    }

    /* Navbar */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: rgba(0,0,0,0.6);
      padding: 15px 30px;
      backdrop-filter: blur(10px);
    }
    .navbar h1 {
      margin: 0;
      font-size: 22px;
    }
    .navbar a {
      color: #fff;
      text-decoration: none;
      margin-left: 20px;
      font-weight: bold;
      transition: 0.3s;
    }
    .navbar a:hover {
      color: #ffd700;
    }
    .logout-btn {
      background: crimson;
      padding: 8px 15px;
      border-radius: 6px;
    }
    .logout-btn:hover {
      background: darkred;
    }

    /* Dashboard Layout */
    .dashboard-container {
      display: flex;
      min-height: calc(100vh - 60px);
    }

    /* Sidebar */
    .sidebar {
      width: 220px;
      background: rgba(0,0,0,0.7);
      backdrop-filter: blur(10px);
      padding: 20px;
    }
    .sidebar h2 {
      font-size: 18px;
      margin-bottom: 20px;
    }
    .sidebar a {
      display: block;
      padding: 10px;
      margin: 8px 0;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
      transition: 0.3s;
    }
    .sidebar a:hover {
      background: rgba(255,255,255,0.2);
      color: #ffd700;
    }

    /* Main Content */
    .content {
      flex: 1;
      padding: 30px;
    }
    .content h2 {
      font-size: 28px;
      margin-bottom: 10px;
    }
    .content p {
      margin-bottom: 20px;
      font-size: 16px;
    }

    /* Cards */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }
    .card {
      background: rgba(255,255,255,0.1);
      border-radius: 12px;
      padding: 20px;
      text-align: center;
      transition: 0.3s;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .card:hover {
      transform: translateY(-5px);
      background: rgba(255,255,255,0.2);
    }
    .card h3 {
      margin-bottom: 10px;
      font-size: 20px;
    }
    .card p {
      font-size: 16px;
    }

    /* Footer */
    .footer {
      text-align: center;
      padding: 15px;
      background: rgba(0,0,0,0.7);
      font-size: 14px;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <div class="navbar">
    <h1>Welcome to Admin Dashboard</h1>
    <div>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>
  </div>

  <!-- Dashboard -->
  <div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
      <h2>Quick Links</h2>
            <a href="manage_scroller.php"> Manage Scrolling</a>
           <a href="manage_journal.php"> Manage Journals</a>
           <a href="manage_patrika.php"> Manage Patrika</a>
            <a href="manage_books.php"> Manage Books</a>
            <a href="view_payments.php"> Manage Orders</a>
    </div>

    <!-- Main Content -->
    <div class="content">
      <h2>Baghajatin Jogoprova Foundation</h2>
      <p>Manage Your Site from here </p>

      <!-- Cards Section -->
      <div class="cards">
        <div class="card">
          <h3>👥 Total Users</h3>
         
        </div>
        <div class="card">
          <h3>📑 Reports</h3>
          
        </div>
        <div class="card">
          <h3>⚙️ Settings</h3>
        
        </div>
        <div class="card">
          <h3>🚪 Total Orders</h3>
        
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    &copy; <?= date("Y"); ?> Baghajatin Jogoprova Foundation Admin Dashboard | Designed with ❤️
  </div>
</body>
</html>
