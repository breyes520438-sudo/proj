 
<?php
include 'appointments_logic.php'; 
 

session_start();

// Prevent access if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Prevent browser caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

date_default_timezone_set('Asia/Manila');

$mysqli = new mysqli("localhost", "root", "", "study_sessions");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Get user first name
$user_id = $_SESSION['user_id'];
$stmt = $mysqli->prepare("SELECT name FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($fullName);
$stmt->fetch();
$stmt->close();

$firstName = explode(' ', trim($fullName))[0];

function wordMatchScore($a, $b) {
  $wordsA = array_filter(explode(' ', strtolower(preg_replace('/[^a-zA-Z0-9 ]/', '', $a))));
  $wordsB = array_filter(explode(' ', strtolower(preg_replace('/[^a-zA-Z0-9 ]/', '', $b))));
  $common = array_intersect($wordsA, $wordsB);
  $total = max(count($wordsA), count($wordsB));
  return $total > 0 ? (count($common) / $total) * 100 : 0;
}

function findAvailableRoom($type, $mysqli) {
  $roomRanges = [
      'Partner' => range(121, 140),
      'Collab' => range(141, 160)
  ];
  $query = "SELECT room FROM sessions WHERE session_status = 'Scheduled' OR session_status = 'Ongoing'";
  $result = $mysqli->query($query);
  $occupied = [];
  while ($row = $result->fetch_assoc()) {
      $occupied[] = (int)$row['room'];
  }
  foreach ($roomRanges[$type] as $roomId) {
      if (!in_array($roomId, $occupied)) {
          return $roomId;
      }
  }
  return null;
}

$scheduledQuery = "SELECT room_id, session_date, start_time, end_time, session_type, room, participants, topic, study_goal, cost, email, wants_partnered, wants_collaboration FROM sessions WHERE session_status = 'Scheduled' AND (wants_partnered = 1 OR wants_collaboration = 1)";

$result = $mysqli->query($scheduledQuery);
$sessions = [];
while ($row = $result->fetch_assoc()) {
  $sessions[] = $row;
}
$matchedMessage = '';
$processed = [];
 
function normalize_text($t) {
    $t = mb_strtolower(trim($t), 'UTF-8');
    $t = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $t); // keep letters/numbers
    $t = preg_replace('/\s+/', ' ', $t);
    return $t;
}

function tokenize($t) {
    if ($t === null) return [];
    return array_values(array_filter(explode(' ', $t), function($w){ return $w !== ''; }));
}

function remove_stopwords($tokens) {
    // English + a few Filipino stop words + domain words
    $stopWords = [
        'the','a','an','and','for','to','of','with','about','on','in','into','is','are','be','at','by','this','that',
        'sa','ng','ang','ito','iyon','para','mga','kay','ni','ko','mo',' natin','session','topic','study'
    ];
    return array_values(array_filter($tokens, function($w) use ($stopWords){
        return !in_array($w, $stopWords);
    }));
}

function stem_simple($w) {
    // very light suffix stripping (handles common English inflections and Filipino)
    $w = preg_replace('/(ing|ed|ly|es|s|ment|ation|ations|ness)$/', '', $w);
    $w = preg_replace('/(hin|han|um|mag|nag)$/', '', $w); // crude Filipino endings
    return $w;
}

function get_synonym_groups() {
    // Add domain synonyms here; include Filipino equivalents
    return [
        'math' => ['mathematics','algebra','geometry','calc','calculus','numeracy','maths'],
        'problem' => ['exercise','question','task','problem','problema'],
        'solve' => ['answer','resolve','solving','sosolve'],
        'exam' => ['test','quiz','final','midterm','exam','eksamen'],
        'review' => ['study','practice','prep','preparation','review','repaso'],
        'english' => ['writing','grammar','composition','eng'],
        'programming' => ['coding','code','development','dev','program'],
        // Filipino examples
        'repaso' => ['review','reviewing','repaso'],
        'aritmetika' => ['math','arithmetic','aritmetika']
    ];
}

function expand_synonyms_for_tokens($tokens, $synGroups) {
    $expanded = [];
    foreach ($tokens as $t) {
        $group = [$t];
        foreach ($synGroups as $key => $arr) {
            if ($t === $key || in_array($t, $arr)) {
                $group = array_unique(array_merge($group, $arr, [$key]));
            }
        }
        $expanded[$t] = $group;
    }
    return $expanded;
}

function build_document_terms($text, $synGroups) {
    $n = normalize_text($text);
    $tokens = tokenize($n);
    $tokens = array_map('trim', $tokens);
    $tokens = array_map('strval', $tokens);
    $tokens = array_map('strval', array_map('trim', $tokens));
    $tokens = array_map('strtolower', $tokens);
    $tokens = remove_stopwords($tokens);
    $tokens = array_map('stem_simple', $tokens);
    $tokens = array_values(array_filter($tokens, function($w){ return $w !== ''; }));
    // expand synonyms to increase matching flexibility
    $expanded = expand_synonyms_for_tokens($tokens, $synGroups);
    // For vectorization we'll treat each original token and its group members as present
    $bag = [];
    foreach ($expanded as $orig => $group) {
        foreach ($group as $g) $bag[] = $g;
    }
    // return term frequency (counts)
    $tf = [];
    foreach ($bag as $term) {
        $term = trim($term);
        if ($term === '') continue;
        if (!isset($tf[$term])) $tf[$term] = 0;
        $tf[$term] += 1;
    }
    return $tf;
}

function compute_idf($docs_tf) {
    $N = count($docs_tf);
    $df = [];
    foreach ($docs_tf as $tf) {
        foreach (array_keys($tf) as $term) {
            if (!isset($df[$term])) $df[$term] = 0;
            $df[$term] += 1;
        }
    }
    $idf = [];
    foreach ($df as $term => $dcount) {
        $idf[$term] = log( ($N + 1) / ($dcount + 1) ) + 1; // smoothed idf
    }
    return $idf;
}

function tfidf_vector($tf, $idf) {
    $vec = [];
    foreach ($tf as $term => $count) {
        $vec[$term] = $count * ($idf[$term] ?? 1);
    }
    return $vec;
}

function cosine_similarity($v1, $v2) {
    if (empty($v1) || empty($v2)) return 0.0;
    $dot = 0.0; $n1 = 0.0; $n2 = 0.0;
    foreach ($v1 as $k => $val) {
        $dot += $val * ($v2[$k] ?? 0.0);
        $n1 += $val * $val;
    }
    foreach ($v2 as $val) $n2 += $val * $val;
    if ($n1 == 0 || $n2 == 0) return 0.0;
    return ($dot / (sqrt($n1) * sqrt($n2)));
}

function fuzzy_partial_score($a, $b) {
    // normalized similar_text percent for fuzzy partial words
    if (!$a || !$b) return 0;
    similar_text($a, $b, $percent);
    return $percent; // 0-100
}

// --- Prepare TF-IDF corpus for topics and goals ---
$synGroups = get_synonym_groups();

$docs_topic_tf = [];
$docs_goal_tf = [];
foreach ($sessions as $idx => $s) {
    $docs_topic_tf[$idx] = build_document_terms($s['topic'] ?? '', $synGroups);
    $docs_goal_tf[$idx]  = build_document_terms($s['study_goal'] ?? '', $synGroups);
}

// compute idf across corpus
$idf_topic = compute_idf($docs_topic_tf);
$idf_goal = compute_idf($docs_goal_tf);

// precompute vectors
$topic_vectors = []; $goal_vectors = [];
foreach ($sessions as $i => $s) {
    $topic_vectors[$i] = tfidf_vector($docs_topic_tf[$i], $idf_topic);
    $goal_vectors[$i]  = tfidf_vector($docs_goal_tf[$i], $idf_goal);
}

/* Now perform hybrid matching using TF-IDF cosine + fuzzy token overlap.
   We'll iterate sessions and try to find compatible ones (similar date/time).
*/
$matchedMessage = '';
$processed = [];
$N = max(1, count($sessions));

foreach ($sessions as $i => $sessionA) {
    if (in_array($sessionA['room_id'], $processed)) continue;
    $matches = [$sessionA];

    foreach ($sessions as $j => $sessionB) {
        if ($i === $j) continue;
        if (in_array($sessionB['room_id'], $processed)) continue;

        // require same date and identical start/end time (keep your rule)
        if ($sessionA['session_date'] !== $sessionB['session_date'] ||
            $sessionA['start_time'] !== $sessionB['start_time'] ||
            $sessionA['end_time'] !== $sessionB['end_time']) continue;

        // TF-IDF cosine for topic and goal (0..1)
        $cos_topic = cosine_similarity($topic_vectors[$i], $topic_vectors[$j]);
        $cos_goal  = cosine_similarity($goal_vectors[$i], $goal_vectors[$j]);

        // fuzzy fallback using raw normalized strings (0..100)
        $rawTopicA = normalize_text($sessionA['topic']);
        $rawTopicB = normalize_text($sessionB['topic']);
        $fuzzyTopic = fuzzy_partial_score($rawTopicA, $rawTopicB);

        $rawGoalA = normalize_text($sessionA['study_goal']);
        $rawGoalB = normalize_text($sessionB['study_goal']);
        $fuzzyGoal = fuzzy_partial_score($rawGoalA, $rawGoalB);

        // combine cosine (scale to 0-100) and fuzzy (already 0-100)
        $topicScore = max($cos_topic * 100, $fuzzyTopic);
        $goalScore  = max($cos_goal * 100, $fuzzyGoal);

        // small bonus if session types match (Solo / Partner / Collab)
        $typeBonus = ($sessionA['session_type'] === $sessionB['session_type']) ? 5 : 0;

        // small bonus for both wanting partnership/collab flags
        $intentBonus = 0;
        if (!empty($sessionA['wants_partnered']) && !empty($sessionB['wants_partnered'])) $intentBonus += 5;
        if (!empty($sessionA['wants_collaboration']) && !empty($sessionB['wants_collaboration'])) $intentBonus += 5;

        // time-of-day similarity small factor (same hour window)
        $startA = strtotime($sessionA['start_time']);
        $startB = strtotime($sessionB['start_time']);
        $timeDiff = abs($startA - $startB) / 3600.0; // hours
        $timeBonus = ($timeDiff <= 0.5) ? 3 : (($timeDiff <= 1) ? 1 : 0);

        // weighted average: topic(40%) + goal(45%) + extras(15%)
        $extras = $typeBonus + $intentBonus + $timeBonus; // up to ~15
        $avgScore = ($topicScore * 0.40) + ($goalScore * 0.45) + ($extras);

        // dynamic threshold: base 55; + small increase if lots of sessions (to reduce false matches)
        $baseThreshold = 55;
        $dynamicThreshold = $baseThreshold + min(10, floor($N / 20)); // +1 for every 20 sessions up to +10

        if ($avgScore >= $dynamicThreshold) {
            $matches[] = $sessionB;
        }
    }

    if (count($matches) > 1) {
        // mark processed
        $processed = array_merge($processed, array_column($matches, 'room_id'));

        // determine new type & room like before
        $newType = (count($matches) == 2) ? 'Partner' : 'Collab';
        $newRoom = findAvailableRoom($newType, $mysqli);
        if (!$newRoom) continue;

        // merge participants & emails & topics & goals (fixed email collection)
$allParticipants = [];
$allEmails = [];
$topics = [];
$goals = [];

foreach ($matches as $match) {
    // 1) try decode participants JSON or fallback to CSV
    $decoded = json_decode($match['participants'], true);
    if (!is_array($decoded)) {
        $decoded = preg_split('/\s*,\s*/', trim($match['participants'], '[]"'));
    }

    foreach ($decoded as $entry) {
        $entry = trim($entry);
        if ($entry === '') continue;

        // handle "Name - email@example.com" or just "Name"
        if (strpos($entry, ' - ') !== false) {
            $parts = explode(' - ', $entry, 2);
            $name = trim($parts[0]);
            $emailFromEntry = filter_var(trim($parts[1]), FILTER_VALIDATE_EMAIL) ? trim($parts[1]) : '';
        } else {
            $name = $entry;
            $emailFromEntry = '';
        }

        if ($name !== '') $allParticipants[] = $name;
        if ($emailFromEntry !== '') $allEmails[] = $emailFromEntry;
    }

    // 2) fallback: if session row has an email column, use it
    if (!empty($match['email']) && filter_var($match['email'], FILTER_VALIDATE_EMAIL)) {
        $allEmails[] = $match['email'];
    }

    // topics/goals
    if (!empty($match['topic'])) $topics[] = $match['topic'];
    if (!empty($match['study_goal'])) $goals[] = $match['study_goal'];
}

// dedupe and format
$allParticipants = array_values(array_unique(array_map('trim', $allParticipants)));
$allEmails = array_values(array_unique(array_filter(array_map('trim', $allEmails))));

$combinedParticipants = json_encode($allParticipants);
$combinedTopic = implode(' / ', array_unique(array_filter($topics)));
$combinedGoal = implode(' / ', array_unique(array_filter($goals)));
$combinedEmails = implode(' / ', $allEmails);  

        // duration and cost like your original logic
        $date = $sessionA['session_date'];
        $start = $sessionA['start_time'];
        $end = $sessionA['end_time'];
        $durationMinutes = (strtotime($end) - strtotime($start)) / 60;
        $hours = floor($durationMinutes / 60);
        $minutes = $durationMinutes % 60;
        $cost = 0;
        if ($newType === 'Partner') {
            if ($hours >= 1) $cost += 140 * $hours;
            if ($minutes >= 30) $cost += 80;
        } else {
            if ($hours >= 1) $cost += 200 * $hours;
            if ($minutes >= 30) $cost += 120;
        }

        // delete originals and insert merged session
        foreach ($matches as $m) {
            $delId = intval($m['room_id']);
            $mysqli->query("DELETE FROM sessions WHERE room_id = $delId");
        }

        $stmt = $mysqli->prepare("INSERT INTO sessions (
            session_date, start_time, end_time,
            session_type, room, participants,
            topic, study_goal, cost,
            email,
            session_status, wants_partnered, wants_collaboration
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Scheduled', 0, 0)");

        $stmt->bind_param(
            "ssssisssds",
            $date,
            $start,
            $end,
            $newType,
            $newRoom,
            $combinedParticipants,
            $combinedTopic,
            $combinedGoal,
            $cost,
            $combinedEmails
        );

        $stmt->execute();
        $stmt->close();

        $matchedMessage .= "<p><strong>Matched:</strong> " . implode(', ', array_unique($allParticipants)) . "<br>
            <strong>Type:</strong> $newType | <strong>Room:</strong> $newRoom<br>
            <strong>Topic:</strong> $combinedTopic<br>
            <strong>Goal:</strong> $combinedGoal<br>
            <strong>Cost:</strong> ₱$cost</p><hr>";
    }
}

/***** END UPGRADED HYBRID MATCHING BLOCK *****/

?>

<?php if (!empty($matchedMessage)): ?>
  <script>
document.addEventListener("DOMContentLoaded", function() {
  const popup = document.createElement("div");
  popup.style.position = "fixed";
  popup.style.top = "30px";
  popup.style.right = "30px";
  popup.style.backgroundColor = "#1e1e1e"; // dark background
  popup.style.color = "#fff";
  popup.style.padding = "20px";
  popup.style.borderRadius = "12px";
  popup.style.boxShadow = "0 0 20px 5px orange"; // orange outer glow
  popup.style.zIndex = 9999;
  popup.style.maxWidth = "300px";
  popup.style.fontFamily = "Arial, sans-serif";

  popup.innerHTML = `
    <h4 style="color: orange; margin-top: 0; font-size: 18px;">✨ Automatic Match Found</h4>
    <div style="font-size: 14px; margin-bottom: 10px;">
      <?= json_encode($matchedMessage) ?> 
      
    </div>
    <button 
      onclick="this.parentElement.remove()" 
      style="
        margin-top: 10px;
        padding: 6px 12px;
        background: orange;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        transition: background 0.3s;">
      Close
    </button>
  `;

  document.body.appendChild(popup);
});
</script>

<?php endif; 
// Fetch appointments
$appointments = [];
$occupiedRooms = [];
$now = new DateTime();

$sql = "SELECT * FROM sessions ORDER BY room_id DESC";
$result = $mysqli->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $start = new DateTime("{$row['session_date']} {$row['start_time']}");
        $end = new DateTime("{$row['session_date']} {$row['end_time']}");
        $status = ($now >= $start && $now <= $end) ? 'Ongoing' : (($now < $start) ? 'Not yet started' : 'Ended');
        $row['status'] = $status;
        $appointments[] = $row;
        if ($status === 'Ongoing') $occupiedRooms[] = (int)$row['room'];
    }
}


// Compute current ISO week number
$now = new DateTime();
$currentWeek = (int)$now->format("W");

// Calculate total cost for current week
$salesQuery = "SELECT SUM(cost) as total_sales 
               FROM sessions 
               WHERE WEEK(session_date, 3) = ?";
$stmt = $mysqli->prepare($salesQuery);  
$stmt->bind_param("i", $currentWeek);
$stmt->execute();
$stmt->bind_result($totalSales);
$stmt->fetch();
$stmt->close();

$soloCountQuery = "
    SELECT COUNT(*) AS solo_count 
    FROM sessions 
    WHERE session_type = 'Solo' 
      AND WEEK(session_date, 3) = WEEK(CURDATE(), 3)
      AND YEAR(session_date) = YEAR(CURDATE())
";
$soloCountResult = $mysqli->query($soloCountQuery);
$soloCount = 0;
if ($soloCountResult && $row = $soloCountResult->fetch_assoc()) {
    $soloCount = $row['solo_count'];
}
$totalUsersResult = $mysqli->query("SELECT COUNT(*) AS total FROM users");
$totalUsers = 0;
if ($totalUsersResult && $row = $totalUsersResult->fetch_assoc()) {
    $totalUsers = $row['total'];
}
$today = new DateTime();
$startOfWeek = (clone $today)->modify('monday this week')->format('Y-m-d');
$endOfWeek = (clone $today)->modify('sunday this week')->format('Y-m-d');

// Count all Partner sessions scheduled this week
$stmt = $mysqli->prepare("
    SELECT COUNT(*) FROM sessions 
    WHERE session_type = 'Partner' 
    AND session_date BETWEEN ? AND ?
");
$stmt->bind_param("ss", $startOfWeek, $endOfWeek);
$stmt->execute();
$stmt->bind_result($partnerThisWeekCount);
$stmt->fetch();
$stmt->close();

$today = new DateTime();
$startOfWeek = (clone $today)->modify('monday this week')->format('Y-m-d');
$endOfWeek = (clone $today)->modify('sunday this week')->format('Y-m-d');

$stmt = $mysqli->prepare("
    SELECT COUNT(*) FROM sessions 
    WHERE session_type = 'Collab' 
    AND session_date BETWEEN ? AND ?
");
$stmt->bind_param("ss", $startOfWeek, $endOfWeek);
$stmt->execute();
$stmt->bind_result($collabThisWeekCount);
$stmt->fetch();
$stmt->close();

?>

<?php
$showReceipt = false;
$receiptData = [];

// Only fetch receipt if last_session_id is set
if (!empty($_SESSION['last_session_id'])) {
    $session_id = $_SESSION['last_session_id'];

    $stmt = $mysqli->prepare("
        SELECT s.*, p.payment_method, p.amount, p.status AS payment_status
        FROM sessions s
        LEFT JOIN payments p ON s.room_id = p.session_id
        WHERE s.room_id = ?
    ");

    if ($stmt) {
        $stmt->bind_param("i", $session_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $row = $result->fetch_assoc()) {
            // Decode participants if JSON (automatic match may store as JSON)
            $participants = $row['participants'];
            $decoded = json_decode($participants, true);
            if (!is_array($decoded)) {
                // fallback if stored as string
                $decoded = preg_split('/\s*,\s*/', trim($participants, '[]"'));
            }

            $row['participants'] = implode(', ', array_map('trim', $decoded));

            // Combine topic & study goal if automatic match
            if ($row['session_type'] === 'Partner' || $row['session_type'] === 'Collab') {
                // Topic and study_goal may already be merged in DB, keep as is
                $row['topic'] = $row['topic'];
                $row['study_goal'] = $row['study_goal'];
            }

            $receiptData = $row;
            $showReceipt = true;
        }
        $stmt->close();
    }

    unset($_SESSION['last_session_id']); // show only once
}
?>

<?php if ($showReceipt): ?>
<div id="receiptModal" style="
    position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
    background: #1e1e1e; color: #fff; width: 360px; padding: 20px;
    font-family: monospace; border: 2px solid orange; border-radius: 8px;
    box-shadow: 0 0 20px rgba(255,165,0,0.5); z-index: 9999;
">
    <div style="text-align:center; border-bottom:1px dashed orange; padding-bottom:5px; margin-bottom:10px;">
        <strong style="font-size:16px; color:orange;">✨ MAPLE CO-WORKING ✨</strong><br>
        <small style="color:#ccc;">Session Receipt</small>
    </div>

    <p><strong>Room:</strong> <?= htmlspecialchars($receiptData['room']) ?></p>
    <p><strong>Type:</strong> <?= htmlspecialchars($receiptData['session_type']) ?></p>
    <p><strong>Date:</strong> <?= htmlspecialchars($receiptData['session_date']) ?></p>
    <p><strong>Time:</strong> <?= htmlspecialchars($receiptData['start_time']) ?> - <?= htmlspecialchars($receiptData['end_time']) ?></p>
    <p><strong>Participants:</strong> <?= htmlspecialchars($receiptData['participants']) ?></p>
    <p><strong>Topic:</strong> <?= htmlspecialchars($receiptData['topic']) ?></p>
    <p><strong>Goal:</strong> <?= htmlspecialchars($receiptData['study_goal']) ?></p>
    <p><strong>Payment:</strong> <?= htmlspecialchars($receiptData['payment_method'] ?? 'N/A') ?> - <?= htmlspecialchars($receiptData['payment_status'] ?? 'N/A') ?></p>
    <p><strong>Total:</strong> ₱<?= number_format($receiptData['amount'] ?? 0) ?></p>

    <div style="text-align:center; border-top:1px dashed orange; margin-top:10px; padding-top:5px;">
        <button id="closeReceipt" style="
            padding:6px 16px; background: orange; border:none; color:#000;
            border-radius:4px; cursor:pointer; font-weight:bold;
        ">Close</button>
    </div>
</div>

<script>
document.getElementById('closeReceipt').addEventListener('click', function() {
    document.getElementById('receiptModal').remove();
});
</script>
<?php endif; ?>
 



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #2d2d2d;
      color: white;
    }

    .reports, .appointments {
      margin-top: 20px;
    }

    .report-grid {
      display: flex;
      gap: 20px;
    }
.report-card {
  background-color: white;
  color: orange;
  width: 180px;
  height: 200px;
  border-radius: 15px;
  text-align: center;
  padding: 20px 10px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: space-between;
}

.report-card p {
  font-weight: bold;
  margin: 0;
}

.report-icon {
  font-size: 40px;
  color: orange;
  margin: 10px 0;
  /* Centered naturally between top and number */
}

.report-card h2 {
  background-color: orange;
  color: white;
  padding: 10px 20px;
  border-radius: 10px;
  width: 52px;
  transition: background-color 0.3s ease, transform 0.2s ease;
  font-size: 18px;
  margin: 0;
}

.report-card h2:hover {
  background-color: #ff9900;
  transform: scale(2.2);
}

    .sidebar {
      width: 60px;
      background-color: orange;
      height: 100vh;
      border-top-right-radius: 25px;
      position: fixed;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 20px;
      gap: 30px;
    }

    .save-report-btn {
    background: #ff8c00;
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 15px;
    font-weight: bold;
}
.save-report-btn:hover {
    background: #e67a00;
}

    .sidebar i {
      font-size: 24px;
      color: white;
      cursor: pointer;
      transition: transform 0.2s;
    }

    .sidebar i:hover {
      transform: scale(1.2);
    }

    .content {
      margin-left: 60px;
      padding: 20px;
    }

    .search-bar {
      margin-bottom: 20px;
    }

    input[type="text"] {
      padding: 8px;
      width: 300px;
      border-radius: 20px;
      border: none;
    }

    .dashboard-header {
      display: flex;
      gap: 20px;
    }

    .card {
      background-color: white;
      color: black;
      padding: 20px;
      border-radius: 50px;
      flex: 1;
      height: 300px;
      width: 500px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .ongoing-wrapper {
      background-color: white;
      border-radius: 35px;  
      padding: 20px;
      color: black;
      height: 300px;
      width: 200px;
      flex: 2;
      display: flex;
      flex-direction: column;
    }

    .ongoing-header {
      color: orange;
      margin-bottom: 10px;
    }

    .scroll-section {
      overflow-x: auto;
      padding-bottom: 10px;
    }

    .meeting-scroll {
      display: flex;
      gap: 15px;
      width: fit-content;
    }

    .meeting-card {
      background-color: #f5f5f5;
      color: black;
      padding: 15px;
      border-radius: 10px;
      min-width: 220px;
      max-width: 220px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      flex-shrink: 0;
    }

    .meeting-card h4 {
      margin: 0 0 5px 0;
    }

    .meeting-card p {
      margin: 0 0 5px 0;
    }

    .appointments {
      margin-top: 30px;
    }

     
    .room-availability {
      background-color: white;
      border-radius: 15px;
      padding: 20px;
      color: black;
      margin-top: 30px;
      margin-left: 80px;
      margin-bottom: 30px;
      margin-right: 20px;
    }

    .room-header {
      color: orange;
      margin-bottom: 10px;
    }

    .room-scroll {
      display: flex;
      gap: 15px;
      overflow-x: auto;
    }

    .room-card {
      background-color: #f5f5f5;
      color: black;
      padding: 15px;
      border-radius: 10px;
      min-width: 220px;
      max-width: 220px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      flex-shrink: 0;
    }

    .available {
      color: green;
      font-weight: bold;
    }

    .occupied {
      color: red;
      font-weight: bold;
    }
    .dashboard-icon {
  display: inline-block;
  padding: 7px 10px;
  margin: -5px;
   
  color: orange;
  font-weight: bold;
  text-decoration: none;
  border-radius: 8px;
  box-shadow: 0 0 12px rgba(255, 165, 0, 0.4);
  transition: 0.3s ease;
  font-size: 16px;
}

.dashboard-icon:hover { 
  color: #fff;
}
.appointments table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  background-color: #383838;
  border-radius: 10px;
  overflow: hidden;
}

.appointments th {
  background-color: #505050;
  color: orange;
  padding: 12px;
  text-align: center;
  font-weight: bold;
  border-bottom: 2px solid #666;
}

.appointments td {
  background-color: #444;
  color: #fff;
  padding: 10px;
  text-align: center;
  border-bottom: 1px solid #555;
}

.appointments tr:hover td {
  background-color: #555;
  transition: background-color 0.2s ease-in-out;
}

.appointments-scroll {
  max-height: 200px;
  overflow-y: auto;
  border-radius: 10px;
  border: 1px solid #666;
  margin-bottom: 10px;
  background-color: #ff9900;
  padding: 10px;
  box-shadow: inset 0 0 8px rgba(255, 165, 0, 0.2);
  scrollbar-width: thick;
  scrollbar-color: orange #ff9900;
}

/* For WebKit browsers */
.appointments-scroll::-webkit-scrollbar {
  width: 8px;
}

.appointments-scroll::-webkit-scrollbar-track {
  background: #ff9900;
  border-radius: 10px;
}

.appointments-scroll::-webkit-scrollbar-thumb {
  background-color: orange;
  border-radius: 10px;
  border: 2px solid #ff9900;
}

.appointments-scroll::-webkit-scrollbar-thumb:hover {
  background-color: #ff9900;
}
.appointments {
  max-width: 10000px;
  margin: auto;
  font-family: 'Segoe UI', sans-serif;
  color: #fff;
}

h3 {
  margin-bottom: 10px;
  color: #ffa500;
  
}

.appointments-table {
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 0 10px rgba(255, 165, 0, 0.2);
}

.appointments-header,
.appointments-content {
  width: 100%;
  table-layout: fixed;
  border-collapse: collapse;
}

.appointments-header th {
  background: #1a1a1a;
  padding: 14px;
  font-weight: bold;
  color: #ffa500;
   
}

.appointments-body {
  max-height: 300px;
  overflow-y: auto;
}

.appointments-content td {
  padding: 12px 14px;
  background: #2a2a2a;
  color: #eee;
  font-size: 15px;
  border-bottom: 1px solid #2a2a2a; /* invisible but space-preserving */
}

.appointments-content tr:nth-child(even) td {
  background: #262626;
}

.appointments-content tr:hover td {
  background: #333;
  color: #ffa500;
  transition: 0.2s;
}

 
.appointments-header th,
.appointments-content td {
  border: none;
}


  </style>
</head>

<body>
  
  <?php?>
  <?php if ($showReceipt): ?>
<div id="receiptModal" style="
    position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
    background: #fff; color: #000; width: 320px; padding: 20px; 
    font-family: monospace; border: 2px solid #000; border-radius: 6px; 
    box-shadow: 0 0 20px rgba(0,0,0,0.5); z-index: 9999;
">
    <div style="text-align:center; border-bottom: 1px dashed #000; padding-bottom: 5px; margin-bottom:10px;">
        <strong>MAPLE CO-WORKING</strong><br>
        <small>Session Receipt</small>
    </div>
    
    <p><strong>Room:</strong> <?= htmlspecialchars($receiptData['room']) ?></p>
    <p><strong>Type:</strong> <?= htmlspecialchars($receiptData['session_type']) ?></p>
    <p><strong>Date:</strong> <?= htmlspecialchars($receiptData['session_date']) ?></p>
    <p><strong>Time:</strong> <?= htmlspecialchars($receiptData['start_time']) ?> - <?= htmlspecialchars($receiptData['end_time']) ?></p>
    <p><strong>Participants:</strong> <?= htmlspecialchars($receiptData['participants']) ?></p>
    <p><strong>Topic:</strong> <?= htmlspecialchars($receiptData['topic']) ?></p>
    <p><strong>Payment:</strong> <?= htmlspecialchars($receiptData['payment_method']) ?> - <?= htmlspecialchars($receiptData['payment_status']) ?></p>
    <p><strong>Total:</strong> ₱<?= number_format($receiptData['amount']) ?></p>
    
    <div style="text-align:center; border-top: 1px dashed #000; margin-top:10px; padding-top:5px;">
        <button id="closeReceipt" style="padding:5px 15px; background: orange; border:none; color:#000; border-radius:4px; cursor:pointer;">Close</button>
    </div>
</div>

<script>
document.getElementById('closeReceipt').addEventListener('click', function() {
    document.getElementById('receiptModal').style.display = 'none';
});
</script>
<?php endif; ?>
  <form action="auto_save_report.php" method="POST">
      <button type="submit" 
          style="margin-top: 15px;padding:10px 20px; background:#4CAF50; color:white; border:none; border-radius:6px; cursor:pointer; float:right; margin-right:20px;"
>
          Save Weekly Report
      </button>
  </form>

    <form action="weekly_reports.php" method="POST">
      <button type="submit" 
          style="margin-top: 15px;padding:10px 20px; background:#4CAF50; color:white; border:none; border-radius:6px; cursor:pointer; float:right; margin-right:20px;"
>
          Monthly Reports
      </button>
  </form>

<form action="schedule-session.php" method="POST">

<div class="sidebar">
  <i class="fas fa-home" title="Main"></i>
  <a href="schedule-session.php"><i class="fas fa-calendar-plus" title="Set Appointment"></i></a>
  <a href="appointments.php" class="dashboard-icon"> <i class="fas fa-calendar-alt" title= "Upcoming Appointments"></i> </a>
  <a href="kmeans.php"><i class="fas fa-envelope" title="Clusters"></i></a>
  <a href="rooms.php"><i class="fas fa-door-open" title="Rooms"></i></a>
  <a href="settings.php"><i class="fas fa-cog" title="Settings"></i></a>
  <a href="logout.php"><i class="fas fa-sign-out-alt" title="Logout"></i></a>
 
</div>

<div class="content">
    <div class="search-bar">
      <input type="text" placeholder="Maple Co-Working">
  </div>

  <div class="dashboard-header">
    <div class="card">
    <h2>Welcome, <?= htmlspecialchars($firstName) ?>!</h2>
      <p>Have a nice day at work</p>
      <p>Maple Co-working Space</p>
      <img src="images/girl.png" alt="Profile Image" style="width: 249px; height: 250px; margin-left:185px;">
    </div>

    <div class="ongoing-wrapper">
      <h3 class="ongoing-header">Ongoing Meetings</h3>
      <div class="scroll-section">
      <div class="meeting-scroll">
  <?php
  $hasOngoing = false;
  foreach ($appointments as $appt) {
    if ($appt['status'] === 'Ongoing') {
      $hasOngoing = true; 
      echo "<div class='meeting-card'>";
      echo "<h4>{$appt['topic']}</h4>";
      echo "<p style='color: gray;'>Room<strong></strong> {$appt['room']}</p>";
      echo "<p><strong>Type:</strong> {$appt['session_type']}</p>";
      $startTime = (new DateTime($appt['start_time']))->format('h:i A');
      $endTime = (new DateTime($appt['end_time']))->format('h:i A');
      echo "<p><strong>Start:</strong> $startTime</p>";
      echo "<p><strong>End:</strong> $endTime</p>";

      echo "<p><strong>Participants:</strong></p>";

      $participants = json_decode($appt['participants'], true);
      if (!is_array($participants)) {
        $participants = explode(',', trim($appt['participants'], "[]\""));
      }

      echo "<ul style='margin-top: 5px; padding-left: 20px;'>";
      foreach ($participants as $name) {
        echo "<li>" . htmlspecialchars(trim($name)) . "</li>";
      }
      echo "</ul>";
      echo "</div>";
    }
  }

  if (!$hasOngoing) {
    echo "<p style='color: gray; font-style: italic; margin: 90px 300px; flex;'>No ongoing meetings at the moment.</p>";
  }
  ?>
</div>

      </div>
    </div>
  </div>
  <?php  
  
?>
<div class="reports">

      <h3>Reports</h3>
      <div class="report-grid">
  <div class="report-card">
    <p>Total Users</p>
    <i class="fas fa-users report-icon"></i>
    <h2><?= $totalUsers ?></h2>

  </div>

  <div class="report-card">
    <p>Matching Sessions</p>
    <i class="fas fa-random report-icon"></i>
    <h2>20</h2>
  </div>

  <div class="report-card">
    <p>Personal Sessions</p>
    <i class="fas fa-user report-icon"></i>
    <h2><?= $soloCount ?></h2>

  </div>
  <div class="report-card">
    <p>Partner Sessions</p>
    <i class="fas fa-user-friends report-icon"></i>
    <h2><?= $partnerThisWeekCount ?></h2>

  </div>
  <div class="report-card">
    <p>Collab Sessions</p>
    <i class="fas fa-users report-icon"></i>

    <h2><?= $collabThisWeekCount ?></h2>

  </div>


   
  <div class="report-card">
    <p>Weekly Sales</p>
    <i class="fas fa-peso-sign report-icon"></i>
    <h2>₱<?= number_format($totalSales ?? 0) ?></h2>
</div>

 


</div>
    </div>
    <div class="appointments">
  <h3>Appointments</h3>

  <div class="appointments-table">
    <!-- Header -->
    <table class="appointments-header">
      <thead>
        <tr>
          <th>Date</th>
          <th>Start</th>
          <th>End</th>
          <th>Room Type</th>
          <th>Room #</th>
          <th>Topic</th>
          <th>Status</th>
          <th>Fee</th>
        </tr>
      </thead>
    </table>

    <!-- Scrollable Body -->
    <div class="appointments-body">
      <table class="appointments-content">
        <tbody>
          <?php foreach ($appointments as $appt): ?>
            <tr>
            <td><?= (new DateTime($appt['session_date']))->format('F j, Y') ?></td>
              <td><?= (new DateTime($appt['start_time']))->format('g:i A') ?></td>
              <td><?= (new DateTime($appt['end_time']))->format('g:i A') ?></td>
              <td><?= $appt['session_type'] ?></td>
              <td><?= $appt['room'] ?></td>
              <td><?= $appt['topic'] ?></td>
              <td><?= $appt['status'] ?></td>
              <td>₱<?= $appt['cost'] ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>


  </div>

  <div class="room-availability">
    <h3 class="room-header">Available Rooms</h3>
    <div class="room-scroll">
      <?php
      $allRooms = [
        101 => 'Solo', 102 => 'Solo', 103 => 'Solo', 104 => 'Solo', 105 => 'Solo', 106 => 'Solo', 107 => 'Solo', 108 => 'Solo', 109 => 'Solo', 110 => 'Solo', 111 => 'Solo', 112 => 'Solo', 113 => 'Solo', 114 => 'Solo', 115 => 'Solo', 116 => 'Solo', 117 => 'Solo', 118 => 'Solo', 119 => 'Solo', 120 => 'Solo',
        121 => 'Partner', 122 => 'Partner', 123 => 'Partner', 124 => 'Partner', 125 => 'Partner', 126 => 'Partner', 127 => 'Partner', 128 => 'Partner', 129 => 'Partner', 130 => 'Partner', 131 => 'Partner', 132 => 'Partner', 133 => 'Partner', 134 => 'Partner', 135 => 'Partner', 136 => 'Partner', 137 => 'Partner', 138 => 'Partner', 139 => 'Partner', 140 => 'Partner', 
        141 => 'Collab', 142 => 'Collab', 143 => 'Collab', 144 => 'Collab', 145 => 'Collab', 146 => 'Collab', 147 => 'Collab', 148 => 'Collab', 149 => 'Collab', 150 => 'Collab', 151 => 'Collab', 152 => 'Collab', 153 => 'Collab', 154 => 'Collab', 155 => 'Collab', 156 => 'Collab', 157 => 'Collab', 158 => 'Collab', 159 => 'Collab', 160 => 'Collab'
      ];
      foreach ($allRooms as $roomId => $type) {
        $status = in_array($roomId, $occupiedRooms) ? 'Occupied' : 'Available';
        $statusClass = $status === 'Occupied' ? 'occupied' : 'available';
        echo "<div class='room-card'>";
        echo "<h4>Room #$roomId</h4>";
        echo "<p>Type: $type</p>";
        echo "<p>Status: <span class='$statusClass'>$status</span></p>";
        echo "</div>";
      }    
      ?>
    </div>
  </div>
</div>
</form>
<?php if (!empty($_SESSION['weekly_report_saved'])): ?>
<div id="weeklyPopup" style="
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: #4CAF50;
    color: white;
    padding: 20px 30px;
    border-radius: 8px;
    font-size: 18px;
    z-index: 9999;
    text-align: center;
">
    Weekly report has been saved successfully!
    <br><br>
    <button onclick="document.getElementById('weeklyPopup').style.display='none';"
        style="padding:8px 18px; background:white; color:#4CAF50; border:none; border-radius:6px; cursor:pointer;">
        OK
    </button>
</div>

<script>
    setTimeout(() => {
        const p = document.getElementById("weeklyPopup");
        if (p) p.style.display = 'none';
    }, 3000);
</script>

<?php unset($_SESSION['weekly_report_saved']); endif; ?>

</body>

</html>
