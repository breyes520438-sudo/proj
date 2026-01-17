<?php
session_start();
include 'db.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);

    $sql = "SELECT id, name, email FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Generate OTP and expiry
        $otp = random_int(100000, 999999);
        $expires_at = date("Y-m-d H:i:s", strtotime('+10 minutes'));

        // Insert OTP into password_resets table
        $insertSql = "INSERT INTO password_resets (user_id, otp, created_at, expires_at, is_used) VALUES (?, ?, NOW(), ?, 0)";
        $insertStmt = $conn->prepare($insertSql);
        $insertStmt->bind_param("iss", $user['id'], $otp, $expires_at);
        $insertStmt->execute();

        // Send OTP email using PHPMailer (configure SMTP settings here)
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';       // Your SMTP host
            $mail->SMTPAuth = true;
            $mail->Username = 'shitzureyes13@gmail.com';  // Your Gmail address
            $mail->Password = 'zrwv lbne bdmz gvll';     // Your app password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('shitzureyes13@gmail.com', 'Maple Co-working');
            $mail->addAddress($user['email'], $user['name']);
            $mail->Subject = 'Your OTP for Password Reset';
            $mail->Body = "Hi {$user['name']},\n\nYour OTP to reset your password is: $otp\nIt expires in 10 minutes.\n\nIf you did not request this, please ignore this email.";

            $mail->send();

            $_SESSION['reset_user_id'] = $user['id'];
            $success = "OTP sent to your email.";
            header("Location: verify_otp.php");
            exit();

        } catch (Exception $e) {
            $error = "Failed to send OTP email. Please try again later.";
        }

    } else {
        $error = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Forgot Password | Maple Co-working</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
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

    .forgot-container {
      background-color: #2b2b2b;
      padding: 2rem;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(255, 165, 0, 0.3);
      width: 350px;
    }

    h2 {
      margin: 0 0 1rem;
      color: orange;
      text-align: center;
    }

    input[type="email"] {
      width: 93%;
      padding: 0.8rem;
      margin-bottom: 1rem;
      border: none;
      border-radius: 8px;
      background-color: #3a3a3a;
      color: white;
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
  <div class="forgot-container">
    <h2>Forgot Password</h2>

    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="email" name="email" placeholder="Enter your registered email" required />
      <button type="submit">Send OTP</button>
    </form>

    <a href="login.php">Back to Login</a>
  </div>
</body>
</html>
