<?php
session_start();
require_once 'helpers.php';
date_default_timezone_set('Asia/Manila');

// ✅ Redirect if no pending session data
if (!isset($_SESSION['pending_session'])) {
    header("Location: schedule-session.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "study_sessions");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$session = $_SESSION['pending_session'];
$hasMatch = false;
$matchedMessage = "";

// ✅ Check for match in existing sessions (same date, time, topic, goal)
$sql = "SELECT * FROM sessions 
        WHERE session_date = ? 
          AND start_time = ? 
          AND end_time = ? 
          AND topic = ? 
          AND study_goal = ?
          AND session_status NOT IN ('Ended', 'Ended Early')";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $session['session_date'], $session['start_time'], $session['end_time'], $session['topic'], $session['goal']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $hasMatch = true;
    $matchedMessage = "A partner with the same topic and time has been found! Your session is now upgraded to a Partner session.";
    $session['session_type'] = "Partner";
}
$stmt->close();

// ✅ Handle payment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'];
    $payment_status = 'Paid';
    $payment_date = date('Y-m-d H:i:s');
    $user_id = $_SESSION['user_id'] ?? null;

    // Insert into sessions table
    $stmt = $conn->prepare("INSERT INTO sessions 
        (session_date, start_time, end_time, session_type, participants, topic, email, study_goal, room, cost, session_status, wants_partnered, wants_collaboration)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $participants_json = json_encode($session['participants']);

    $stmt->bind_param(
        "sssssssssiiss",
        $session['session_date'],
        $session['start_time'],
        $session['end_time'],
        $session['session_type'],
        $participants_json,
        $session['topic'],
        $session['email'],
        $session['goal'],
        $session['room'],
        $session['cost'],
        $session['session_status'],
        $session['wants_partnered'],
        $session['wants_collaboration']
    );
    $stmt->execute();
    $session_id = $stmt->insert_id;
    $stmt->close();

    // Insert into payments table
    $payStmt = $conn->prepare("INSERT INTO payments (session_id, user_id, amount, payment_method, payment_status, payment_date) VALUES (?, ?, ?, ?, ?, ?)");
    $payStmt->bind_param("iidsss", $session_id, $user_id, $session['cost'], $payment_method, $payment_status, $payment_date);
    $payStmt->execute();
    $payStmt->close();

    // Log activity
    if ($user_id) {
        $first_name = explode(' ', trim($session['participants'][0]))[0];
        $action = "Completed payment for $first_name, Room {$session['room']} via $payment_method";
        $created_at = date('Y-m-d H:i:s');
        $logStmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, created_at) VALUES (?, ?, ?)");
        $logStmt->bind_param("iss", $user_id, $action, $created_at);
        $logStmt->execute();
        $logStmt->close();
    }

    unset($_SESSION['pending_session']);
    echo "<script>alert('Payment successful! Your session has been confirmed.'); window.location.href='main.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Method</title>
<style>
body {
  background-color: #1f1f1f;
  color: white;
  font-family: "Segoe UI", sans-serif;
  margin: 0;
  padding: 0;
}

.container {
  max-width: 700px;
  margin: 50px auto;
  padding: 30px;
  background-color: #2b2b2b;
  border-radius: 12px;
  box-shadow: 0 0 15px rgba(255, 165, 0, 0.4);
}

h2 {
  text-align: center;
  color: orange;
  margin-bottom: 25px;
}

.details {
  background: #333;
  padding: 15px;
  border-radius: 10px;
  margin-bottom: 25px;
}

.details p {
  margin: 8px 0;
  font-size: 15px;
}

label {
  color: orange;
  font-weight: bold;
  display: block;
  margin-top: 10px;
}

select, button {
  width: 100%;
  padding: 10px;
  margin-top: 8px;
  border: none;
  border-radius: 6px;
  font-size: 16px;
}

select {
  background-color: #444;
  color: white;
}

button {
  background-color: orange;
  color: black;
  font-weight: bold;
  margin-top: 20px;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background-color: #ff9900;
  box-shadow: 0 0 15px rgba(255, 140, 0, 0.9);
}

.back {
  display: block;
  text-align: left;
  margin-bottom: 20px;
}

.back a {
  color: orange;
  text-decoration: none;
  font-weight: bold;
}
</style>
</head>
<body>
<div class="container">
  <div class="back">
    <a href="schedule-session.php">← Back</a>
  </div>

  <h2>Confirm Payment</h2>

  <div class="details">
    <p><strong>Date:</strong> <?= htmlspecialchars($session['session_date']) ?></p>
    <p><strong>Time:</strong> <?= htmlspecialchars($session['start_time']) ?> - <?= htmlspecialchars($session['end_time']) ?></p>
    <p><strong>Type:</strong> <?= htmlspecialchars($session['session_type']) ?></p>
    <p><strong>Room:</strong> <?= htmlspecialchars($session['room']) ?></p>
    <p><strong>Topic:</strong> <?= htmlspecialchars($session['topic']) ?></p>
    <p><strong>Goal:</strong> <?= htmlspecialchars($session['goal']) ?></p>
    <p><strong>Total Cost:</strong> ₱<?= htmlspecialchars($session['cost']) ?></p>
  </div>

  <?php if ($hasMatch): ?>
  <div style="background-color:#ff9800;color:#1f1f1f;padding:10px;border-radius:8px;text-align:center;font-weight:bold;margin-bottom:20px;">
    <?= $matchedMessage ?>
  </div>
  <?php endif; ?>

  <form method="POST">
    <label for="payment_method">Select Payment Method</label>
    <select name="payment_method" id="payment_method" required>
      <option value="">-- Choose Payment Method --</option>
      <option value="GCash">GCash</option>
      <option value="PayMaya">PayMaya</option>
      <option value="Cash">Cash</option>
    </select>

    <button type="submit">Confirm and Pay</button>
  </form>
</div>
</body>
</html>
