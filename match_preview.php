<?php
$conn = new mysqli("localhost", "root", "", "study_sessions");
if ($conn->connect_error) die("DB Error");

function keywordScore($a, $b) {
  $aw = array_filter(array_map('strtolower', preg_split('/\W+/', $a)));
  $bw = array_filter(array_map('strtolower', preg_split('/\W+/', $b)));
  return count(array_intersect($aw, $bw)) / max(1, count(array_unique($aw)));
}

$type = $_GET['type'] ?? '';
$topic = $_GET['topic'] ?? '';
$goal = $_GET['goal'] ?? '';
$wants_partnered = $_GET['partnered'] ?? 0;
$wants_collaboration = $_GET['collab'] ?? 0;

$matches = [];

$sql = "SELECT participants, topic, study_goal, wants_partnered, wants_collaboration 
        FROM sessions 
        WHERE session_date >= CURDATE() 
        AND (wants_partnered = 1 OR wants_collaboration = 1) 
        ORDER BY session_date DESC 
        LIMIT 20";

$res = $conn->query($sql);
while ($r = $res->fetch_assoc()) {
  $compat = 0;
  if ($r['wants_partnered'] && $wants_partnered) $compat += 0.5;
  if ($r['wants_collaboration'] && $wants_collaboration) $compat += 0.5;

  $compat += 0.3 * keywordScore($topic, $r['topic']);
  $compat += 0.2 * keywordScore($goal, $r['study_goal']);

  $matches[] = [
    'participants' => json_decode($r['participants'], true),
    'topic' => $r['topic'],
    'goal' => $r['study_goal'],
    'compat' => min($compat, 1)
  ];
}

usort($matches, fn($a, $b) => $b['compat'] <=> $a['compat']);
echo json_encode(array_slice($matches, 0, 5));
