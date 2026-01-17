<?php
$conn = new mysqli("localhost", "root", "", "study_sessions");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

date_default_timezone_set('Asia/Manila');
$nowDate = date('Y-m-d');
$nowTime = date('H:i');

// === Automatically update session_status ===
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

// === Handle cancellation ===
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cancel"])) {
    $room_id = $_POST["room_id"];
    $reason = htmlspecialchars($_POST["reason"]);

    $stmt = $conn->prepare("SELECT * FROM sessions WHERE room_id = ?");
    $stmt->bind_param("i", $room_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $insert = $conn->prepare("INSERT INTO canceled_sessions 
            (session_id, room, session_date, start_time, end_time, session_type, topic, email, cost, canceled_reason)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $insert->bind_param(
            "iissssssds",
            $row['room_id'],
            $row['room'],
            $row['session_date'],
            $row['start_time'],
            $row['end_time'],
            $row['session_type'],
            $row['topic'],
            $row['email'],
            $row['cost'],
            $reason
        );
        $insert->execute();
        $insert->close();

        $delete = $conn->prepare("DELETE FROM sessions WHERE room_id = ?");
        $delete->bind_param("i", $room_id);
        $delete->execute();
        $delete->close();

        session_start();
        $_SESSION['canceled_popup'] = true;
        header("Location: appointments.php");
        exit;
        
    } else {
        echo "<script>alert('Session not found.');</script>";
    }

    $stmt->close(); 
}
?>