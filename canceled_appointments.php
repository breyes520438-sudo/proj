<?php
$conn = new mysqli("localhost", "root", "", "study_sessions");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM canceled_sessions ORDER BY canceled_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Canceled Appointments</title>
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

    .session p {
      margin: 6px 0;
    }

    a.back {
      display: inline-block;
      color: orange;
      text-decoration: none;
      margin-bottom: 20px;
      font-weight: bold;
    }

    .no-results {
      text-align: center;
      color: gray;
    }
  </style>
</head>
<body>
  <div class="container">
    <a href="main.php" class="back">&larr; Back to Dashboard</a>
    <h2>Canceled Appointments</h2>

    <?php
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
            echo "<p><strong>Reason:</strong> " . nl2br(htmlspecialchars($row['canceled_reason'])) . "</p>";
            echo "<p><em>Canceled on: " . htmlspecialchars($row['canceled_at']) . "</em></p>";
            echo "</div>";
        }
    } else {
        echo "<p class='no-results'>No canceled appointments.</p>";
    }

    $conn->close();
    ?>
  </div>
</body>
</html>
