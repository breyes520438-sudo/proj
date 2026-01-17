<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You must be logged in to perform this action.'); window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$conn = new mysqli("localhost", "root", "", "study_sessions");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected']) && isset($_POST['new_room'])) {
    $selected = $_POST['selected'];
    $selected_room = (int) $_POST['new_room'];

    // Decode first session for reference
    $first = json_decode($selected[0], true);
    $session_date = $first['session_date'];
    $start_time = $first['start_time'];
    $end_time = $first['end_time'];

    // Determine final session type based on selected session types
    $types = array_map(fn($item) => json_decode($item, true)['session_type'], $selected);
    $types = array_unique($types);
    $count = count($selected);

    // ✅ Updated logic
    if ($count === 2 && $types === ['Solo']) {
        $session_type = 'Partner';
    } elseif ($count >= 2 && (in_array('Partner', $types) || in_array('Collab', $types))) {
        $session_type = 'Collab';
    } elseif ($count >= 3) {
        $session_type = 'Collab';
    } elseif (in_array('Solo', $types) && in_array('Partner', $types)) {
        $session_type = 'Collab';
    } else {
        $session_type = 'Partner';
    }

    // Check selected room availability
    $check = $conn->query("SELECT COUNT(*) as count FROM sessions WHERE room = $selected_room AND session_status IN ('Scheduled', 'Ongoing')");
    $row = $check->fetch_assoc();
    if ((int)$row['count'] > 0) {
        echo "<script>alert('Selected room is not available.'); window.location.href='kmeans.php';</script>";
        exit;
    }

    // Combine session fields
    $combined_topic = [];
    $combined_goal = [];
    $combined_participants = [];
    $emails = [];

    foreach ($selected as $item) {
        $data = json_decode($item, true);

        $combined_topic[] = trim($data['topic']);
        $combined_goal[] = trim($data['study_goal']);
        if (!empty($data['participants'])) $combined_participants[] = trim($data['participants']);
        if (!empty($data['email'])) $emails[] = trim($data['email']);

        // Delete original session
        $stmt = $conn->prepare("DELETE FROM sessions WHERE room_id = ? AND session_date = ? AND start_time = ? AND end_time = ?");
        $stmt->bind_param("isss", $data['room_id'], $data['session_date'], $data['start_time'], $data['end_time']);
        $stmt->execute();
    }

    // Merge values
    $topic_str = implode(" / ", array_unique($combined_topic));
    $goal_str = implode(" / ", array_unique($combined_goal));
    $cleanNames = array_map(fn($n) => trim($n, "[]\"' \\"), $combined_participants);
    $sanitizedNames = array_map(fn($n) => str_replace('"', '', trim($n, "[]'\\")), $cleanNames);
    $participants_str = json_encode(array_values(array_unique($sanitizedNames)));
    $combined_participants = [];

foreach ($selected as $item) {
    $data = json_decode($item, true);

    // Decode JSON array string like '["anna", "jake"]' to real PHP array
    if (!empty($data['participants'])) {
        $decoded = json_decode($data['participants'], true);
        if (is_array($decoded)) {
            $combined_participants = array_merge($combined_participants, $decoded);
        }
    }
}

// Clean and remove duplicates
$unique_names = array_unique(array_map('trim', $combined_participants));

// Final JSON string to store in DB
$participants_str = json_encode(array_values($unique_names));

    $email_final = implode(" / ", array_unique($emails));

    // Time duration in minutes
    function timeToMinutes($t) {
        [$h, $m, $s] = explode(":", $t);
        return ((int)$h * 60 + (int)$m);
    }
    $duration_minutes = timeToMinutes($end_time) - timeToMinutes($start_time);

    // Pricing logic
    $pricing = [
        'Partner' => ['hour' => 140, 'half' => 80],
        'Collab'  => ['hour' => 200, 'half' => 120]
    ];

    $hours = floor($duration_minutes / 60);
    $remainder = $duration_minutes % 60;

    $cost = ($hours * $pricing[$session_type]['hour']) +
            ($remainder >= 30 ? $pricing[$session_type]['half'] : 0);

    // Insert merged session
    $stmt = $conn->prepare("INSERT INTO sessions (room, session_type, cost, start_time, end_time, session_date, topic, study_goal, participants, email, session_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Scheduled')");
    $stmt->bind_param("isisssssss", $selected_room, $session_type, $cost, $start_time, $end_time, $session_date, $topic_str, $goal_str, $participants_str, $email_final);
    $stmt->execute();

    // Log activity
    $participantNames = implode(", ", array_unique($cleanNames));
    $actionText = "Matched session for  $participantNames, Room $selected_room";
    $actionType = 'Session Merge';
    $currentEmail = $_SESSION['user_email'] ?? $email_final;

    $log_stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, created_at, user_email, room_id, action_type) VALUES (?, ?, NOW(), ?, ?, ?)");
    $log_stmt->bind_param("issis", $user_id, $actionText, $currentEmail, $selected_room, $actionType);
    $log_stmt->execute();
    $log_stmt->close();

    // Show styled popup
    echo <<<HTML
    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <title>Session Merge Success</title>
    <style>
      body {
        background-color: #2d2d2d;
        font-family: Arial, sans-serif;
        margin: 0;
        color: white;
      }
      .overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.75);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
      }
      .popup {
        background: #1e1e1e;
        padding: 30px 40px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 0 15px orange;
        max-width: 400px;
      }
      .popup h2 {
        color: #00ffcc;
        margin-bottom: 15px;
      }
      .popup p {
        font-size: 16px;
        margin-bottom: 20px;
      }
      .popup button {
        background: orange;
        color: white;
        border: none;
        padding: 10px 20px;
        font-weight: bold;
        border-radius: 5px;
        cursor: pointer;
      }
      .popup button:hover {
        background: #e69500;
      }
    </style>
    </head>
    <body>

    <div class="overlay">
      <div class="popup">
        <h2>Success!</h2>
        <p>Sessions merged as a <strong>$session_type</strong> session.<br>Total Cost: <strong>₱$cost</strong></p>
        <button onclick="window.location.href='kmeans.php'">Close</button>
      </div>
    </div>

    </body>
    </html>
    HTML;

    exit;
} else {
    echo "<script>alert('Invalid transfer request.'); window.location.href='kmeans.php';</script>";
    exit;
}
?>
