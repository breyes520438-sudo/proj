<?php
session_start();
require_once 'appointments_logic.php';

$conn = new mysqli("localhost", "root", "", "study_sessions");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

date_default_timezone_set('Asia/Manila');
$nowDate = date('Y-m-d');
$nowTime = date('H:i');

// Automatically update session_status
$updateSql = "UPDATE sessions SET session_status = 
  CASE 
    WHEN session_date < ? OR (session_date = ? AND end_time <= ?) THEN 'Ended'
    WHEN session_date = ? AND start_time <= ? AND end_time > ? THEN 'Ongoing'
    ELSE 'Scheduled'
  END";
$updateStmt = $conn->prepare($updateSql);
$updateStmt->bind_param("ssssss", $nowDate, $nowDate, $nowTime, $nowDate, $nowTime, $nowTime);
$updateStmt->execute();
$updateStmt->close();

// Check if canceled flag is set
$showCanceledPopup = false;
if (isset($_SESSION['canceled_popup'])) {
    $showCanceledPopup = true;
    unset($_SESSION['canceled_popup']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upcoming Appointments</title>
  <style>
    body {
      background-color: #1f1f1f;
      color: white;
      font-family: "Segoe UI", sans-serif;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 30px;
      background-color: #2b2b2b;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(255, 165, 0, 0.4);
    }

    h2 {
      color: orange;
      text-align: center;
      margin-bottom: 30px;
    }

    .session {
      background-color: #444;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
      box-shadow: 0 0 10px rgba(255, 165, 0, 0.2);
    }

    .view-canceled-btn {
      display: inline-block;
      padding: 10px 20px;
      background-color: orange;
      color: black;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
      box-shadow: 0 0 10px rgba(255, 165, 0, 0.5);
      transition: background-color 0.3s, box-shadow 0.3s;
      margin-top: 30px;
    }

    .view-canceled-btn:hover {
      background-color: #ff9900;
      box-shadow: 0 0 15px rgba(255, 140, 0, 0.8);
    }

    .session p {
      margin: 5px 0;
    }

    textarea {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border-radius: 6px;
      border: none;
      resize: vertical;
      font-size: 14px;
      background-color: #333;
      color: white;
    }

    button {
      margin-top: 10px;
      background-color: orange;
      border: none;
      padding: 10px 25px;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      color: black;
      box-shadow: 0 0 10px rgba(255, 165, 0, 0.5);
    }

    button:hover {
      background-color: #ff9900;
      box-shadow: 0 0 15px rgba(255, 140, 0, 0.8);
    }

    a.back {
      display: inline-block;
      color: orange;
      text-decoration: none;
      margin-bottom: 20px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div style="text-align: center; margin-top: 20px;">
    <a href="canceled_appointments.php" class="view-canceled-btn">View Canceled Appointments</a>
  </div>

  <div class="container">
    <a href="main.php" class="back">&larr; Back to Dashboard</a>
    <h2>Upcoming Appointments</h2>

    <?php
    $sql = "SELECT * FROM sessions 
            WHERE 
              (session_date > ? OR (session_date = ? AND start_time > ?)) 
              AND session_status = 'Scheduled' 
            ORDER BY session_date, start_time";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nowDate, $nowDate, $nowTime);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "<div class='session'>";
        echo "<p><strong>Date:</strong> " . htmlspecialchars($row['session_date']) . "</p>";
        echo "<p><strong>Time:</strong> " . htmlspecialchars($row['start_time']) . " - " . htmlspecialchars($row['end_time']) . "</p>";
        echo "<p><strong>Type:</strong> " . htmlspecialchars($row['session_type']) . "</p>";
        echo "<p><strong>Topic:</strong> " . htmlspecialchars($row['topic']) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($row['email']) . "</p>";
        echo "<p><strong>Room:</strong> " . htmlspecialchars($row['room']) . "</p>";
        echo "<p><strong>Cost:</strong> ₱" . htmlspecialchars($row['cost']) . "</p>";
    ?>
        <form method="POST" action="appointments_logic.php">
          <input type="hidden" name="room_id" value="<?= $row['room_id'] ?>">
          <textarea name="reason" placeholder="Reason for cancellation" required></textarea>
          <button type="submit" name="cancel">Cancel Appointment</button>
        </form>
    <?php
        echo "</div>";
      }
    } else {
      echo "<p style='text-align:center;'>No upcoming appointments.</p>";
    }
    $stmt->close();
    $conn->close();
    ?>
  </div>

  <?php if ($showCanceledPopup): ?>
    <div id="custom-popup-overlay" style="
      position: fixed;
      top: 0; left: 0;
      width: 100vw;
      height: 100vh;
      background: #2d2d2d;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
    ">
      <div style="
        background: #3c3c3c;
        color: white;
        padding: 30px 35px;
        border-radius: 14px;
        box-shadow: 0 0 15px orange;
        text-align: center;
        max-width: 360px;
        position: relative;
      ">
        <span onclick="document.getElementById('custom-popup-overlay').style.display='none';" style="
          position: absolute;
          top: 10px;
          right: 15px;
          color: orange;
          font-size: 22px;
          font-weight: bold;
          cursor: pointer;
        ">&times;</span>
        <p style='margin-bottom: 20px; font-size: 18px;'>✅ <strong>Session canceled successfully.</strong></p>
        <button onclick="document.getElementById('custom-popup-overlay').style.display='none';" style='
          padding: 10px 20px;
          background-color: orange;
          border: none;
          border-radius: 8px;
          font-weight: bold;
          cursor: pointer;
          color: black;
        '>Okay</button>
      </div>
    </div>
  <?php endif; ?>
</body>
</html>
