<?php
session_start();

include 'db.php';
date_default_timezone_set('Asia/Manila');

$error = '';

if (!isset($_SESSION['reset_user_id'])) {
    header("Location: forgot_password.php");
    exit();
}

$user_id = $_SESSION['reset_user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $otp_input = trim($_POST['otp']);

    $sql = "SELECT * FROM password_resets 
            WHERE user_id = ? AND otp = ? AND is_used = 0 
            ORDER BY created_at DESC LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $user_id, $otp_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $reset = $result->fetch_assoc();
        $expires_at = strtotime($reset['expires_at']);
        $now = time();

        if ($expires_at >= $now) {
          // Mark OTP as used
          $update = $conn->prepare("UPDATE password_resets SET is_used = 1 WHERE id = ?");
          $update->bind_param("i", $reset['id']);
          $update->execute();
      
          $_SESSION['otp_verified'] = true;
          header("Location: reset_password.php");
          exit(); // ← IMPORTANT: this ensures script stops after redirect
      
      } else {
          // Expired OTP, redirect or show error
          header("Location: reset_password.php");
          exit();
      }
      
    } else {
        $error = "Invalid OTP.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Verify OTP</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    /* your existing styles here */
    body {
      margin: 0;
      padding: 0;
      font-family: "Segoe UI", sans-serif;
      background-color: #1f1f1f;
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .container {
      background-color: #2b2b2b;
      padding: 2rem;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(255, 165, 0, 0.3);
      width: 350px;
      margin-right: 20px;
    }
    h2 {
      margin: 0 0 1rem;
      color: orange;
      text-align: center;
    }
    input[type="text"] {
      width: 92%;
      padding: 0.8rem;
      margin-bottom: 1rem;
      border: none;
      border-radius: 8px;
      background-color: #3a3a3a;
      color: white;
      font-size: 1.2rem;
      letter-spacing: 0.2rem;
      text-align: center;
    }
    button {
      width: 100%;
      background-color: orange;
      color: #1f1f1f;
      padding: 0.8rem;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      font-size: 1rem;
    }
    button:hover {
      background-color: #ffb84d;
    }
    .error {
      background: #ff4d4d;
      color: white;
      padding: 0.5rem;
      margin-bottom: 1rem;
      border-radius: 8px;
      text-align: center;
    }
    a {
      display: block;
      color: orange;
      text-align: center;
      margin-top: 1rem;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Verify OTP</h2>
    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" autocomplete="off">
      <input type="text" name="otp" placeholder="Enter 6-digit OTP" maxlength="6" required pattern="\d{6}" title="6 digit OTP" autofocus />
      <button type="submit">Verify OTP</button>
    </form>
  </div>
</body>
</html>
