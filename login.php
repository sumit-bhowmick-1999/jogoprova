<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body.login-body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #1d2b64, #f8cdda);
    }

    /* Login Box */
    .login-box {
      width: 350px;
      padding: 40px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      backdrop-filter: blur(12px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.3);
      text-align: center;
      animation: fadeIn 1s ease;
    }

    .login-box h2 {
      margin-bottom: 20px;
      color: #fff;
      font-size: 26px;
      font-weight: bold;
    }

    .login-box input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
      font-size: 15px;
      outline: none;
      transition: 0.3s;
    }
    .login-box input::placeholder {
      color: rgba(255,255,255,0.7);
    }
    .login-box input:focus {
      background: rgba(255, 255, 255, 0.3);
      box-shadow: 0 0 8px #ffd700;
    }

    .login-box button {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      border: none;
      border-radius: 8px;
      background: linear-gradient(to right, #ff512f, #dd2476);
      color: #fff;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    .login-box button:hover {
      background: linear-gradient(to right, #dd2476, #ff512f);
      transform: translateY(-2px);
    }

    /* Error message */
    .error {
      background: rgba(255, 0, 0, 0.7);
      padding: 8px;
      border-radius: 6px;
      color: #fff;
      margin-bottom: 15px;
      font-size: 14px;
    }

    /* Animation */
    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.9); }
      to { opacity: 1; transform: scale(1); }
    }
  </style>
</head>
<body class="login-body">
  <div class="login-box">
    <h2>🔑 Admin Login</h2>
    <?php if (isset($_SESSION['error'])) { ?>
      <p class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php } ?>
    <form action="authenticate.php" method="POST">
      <input type="email" name="email" placeholder="Enter Email" required><br>
      <input type="text" name="phone" placeholder="Enter Phone Number" required><br>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
