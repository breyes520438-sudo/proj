<?php
$conn = new mysqli("localhost", "root", "", "study_sessions");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selected = $_POST['selected_sessions'] ?? [];
    $new_room = $_POST['target_room'] ?? '';

    if (count($selected) < 2 || !$new_room) {
        header("Location: kmeans.php?error=Select+at+least+2+sessions+and+a+room");
        exit();
    }

    // Determine new session type
    $new_type = count($selected) == 2 ? 'Partner' : 'Collab';

    // Build safe list of room IDs
    $room_ids = implode(",", array_map(fn($id) => "'" . $conn->real_escape_string($id) . "'", $selected));

    // Update session_type and room_id
    $update = $conn->query("UPDATE sessions 
                            SET session_type = '$new_type', room_id = '$new_room'
                            WHERE room_id IN ($room_ids) AND session_status = 'Scheduled'");

    if ($update) {
        header("Location: kmeans.php?success=Sessions+converted+to+$new_type");
    } else {
        header("Location: kmeans.php?error=Failed+to+update+sessions");
    }
}
?>
