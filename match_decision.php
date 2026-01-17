<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "study_sessions");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matchSessionId = $_POST['match_session_id'];
    $decision = $_POST['decision']; // "Partner" or "Collab"

    // Update the matched session type
    $stmt = $mysqli->prepare("UPDATE sessions SET session_type = ?, wants_partnered = 0, wants_collaboration = 0 WHERE room_id = ?");
    $stmt->bind_param("si", $decision, $matchSessionId);
    $stmt->execute();
    $stmt->close();

    // Redirect back
    header("Location: appointments.php");
    exit();
}
?>
