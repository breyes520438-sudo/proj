<?php
include 'db.php';
session_start();
date_default_timezone_set('Asia/Manila');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['room'])) {
    $room = $_POST['room'];
    $today = date('Y-m-d');
    $now = date('H:i:s');

    $sql = "UPDATE sessions 
            SET end_time = ?, session_status = 'Ended Early' 
            WHERE room = ? 
              AND session_date = ? 
              AND start_time <= ? 
              AND end_time > ? 
              AND session_status NOT IN ('Ended', 'Ended Early')";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $now, $room, $today, $now, $now);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "✅ Session for Room $room ended early successfully.";

            // ✅ ADD: Log to activity_logs
            if (isset($_SESSION['user_id'])) {
                $user_id = $_SESSION    ['user_id'];

                // Get first participant's name
                $fetch = $conn->prepare("SELECT participants FROM sessions WHERE room = ? AND session_date = ? ORDER BY room_id DESC LIMIT 1");
                $fetch->bind_param("ss", $room, $today);
                $fetch->execute();
                $result = $fetch->get_result();
                $row = $result->fetch_assoc();
                $first_name = "Unknown";

                if ($row && !empty($row['participants'])) {
                    $participants = explode(",", $row['participants']);
                
                    // Remove brackets and quotes, get first word of the first participant
                    $raw_name = trim($participants[0]);
                    $clean_name = trim($raw_name, "[]\"'"); // remove brackets and quotes
                    $first_name = explode(" ", $clean_name)[0];
                }
                $fetch->close();

                $action = "Ended appointment early for $first_name, Room $room";
                $created_at = date('Y-m-d H:i:s');
                $log = $conn->prepare("INSERT INTO activity_logs (user_id, action, created_at) VALUES (?, ?, ?)");
                $log->bind_param("iss", $user_id, $action, $created_at);
                $log->execute();
                $log->close();
            }
            // ✅ END ADD
        } else {
            echo "⚠️ No active session matched Room $room at this time. It may have already ended or not yet started.";
        }
    } else {
        echo "❌ Database error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "❌ Invalid request.";
}
?>
