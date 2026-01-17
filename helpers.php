<?php
function computeSessionStatus($session_date, $start_time, $end_time) {
    date_default_timezone_set('Asia/Manila');

    $currentDate = date("Y-m-d");
    $currentTime = strtotime(date("H:i"));
    $startTimestamp = strtotime($start_time);
    $endTimestamp = strtotime($end_time);

    if ($session_date < $currentDate) {
        return "Ended";
    } elseif ($session_date > $currentDate) {
        return "Not yet started";
    } else {
        // session_date == today
        if ($currentTime < $startTimestamp) {
            return "Not yet started";
        } elseif ($currentTime >= $startTimestamp && $currentTime < $endTimestamp) {
            return "Ongoing";
        } else {
            return "Ended";
        }
    }
}
?>
