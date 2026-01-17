<?php 
include "db.php";
include "report_metrics.php";

$sql = "INSERT INTO reports (
    total_users,
    personal_sessions,
    partner_sessions,
    collab_sessions,
    matching_sessions,
    weekly_sales
) VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "iiiiid",
    $totalUsers,
    $soloCount,
    $partnerThisWeekCount,
    $collabThisWeekCount,
    $matchingSessions,
    $totalSales
);
$stmt->execute();
$stmt->close();
header("Location: main.php?report_saved=1");
exit;
?>