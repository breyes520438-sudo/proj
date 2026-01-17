<?php
$conn = new mysqli("localhost", "root", "", "study_sessions");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

function timeToMinutes($time) {
    [$h, $m, $s] = explode(':', $time);
    return $h * 60 + $m;
}

function normalizeText($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s]/', '', $text);
    $text = str_replace(['matematika'], ['mathematics'], $text);
    return array_unique(array_filter(explode(' ', $text)));
}

function calculateMatchPercentage($a, $b) {
    $score = 0;
    $topicA = normalizeText($a['topic']);
    $topicB = normalizeText($b['topic']);
    $goalA = normalizeText($a['study_goal']);
    $goalB = normalizeText($b['study_goal']);

    $topicMatch = count(array_intersect($topicA, $topicB));
    $goalMatch = count(array_intersect($goalA, $goalB));

    $topicTotal = count(array_unique(array_merge($topicA, $topicB)));
    $goalTotal = count(array_unique(array_merge($goalA, $goalB)));

    $topicScore = $topicTotal > 0 ? ($topicMatch / $topicTotal) * 50 : 0;
    $goalScore = $goalTotal > 0 ? ($goalMatch / $goalTotal) * 30 : 0;

    $score += $topicScore + $goalScore;

    if ($a['session_type'] === $b['session_type']) $score += 10;
    if ($a['session_date'] === $b['session_date'] && $a['start_time'] === $b['start_time'] && $a['end_time'] === $b['end_time']) {
        $score += 10;
    }

    return round($score);
}

function run_kmeans($conn) {
    $q = "SELECT room_id, session_type, cost, start_time, end_time, session_date, topic, study_goal, participants, email, session_status 
          FROM sessions WHERE session_status = 'Scheduled'";
    $res = $conn->query($q);
    $data = [];
    $rows = [];

    while ($row = $res->fetch_assoc()) {
        $row['match_percentages'] = [];
        $rows[] = $row;
    }

    foreach ($rows as $i => &$row) {
        foreach ($rows as $j => $compare) {
            if ($i !== $j && $row['session_date'] === $compare['session_date'] && $row['start_time'] === $compare['start_time'] && $row['end_time'] === $compare['end_time']) {
                $match = calculateMatchPercentage($row, $compare);
                $row['match_percentages'][$compare['email']] = $match . '%';
            }
        }
    }
    unset($row);

    foreach ($rows as $row) {
        $key = $row['session_date'] . '_' . $row['start_time'] . '_' . $row['end_time'] . '_' . $row['session_type'];
        $data[$key][] = $row;
    }

    return $data;
} 

function getAvailableRooms($conn, $type) {
    $roomRanges = [
        'Partner' => range(121, 140),
        'Collab' => range(141, 142)
    ];
    $available = [];
    foreach ($roomRanges[$type] as $room_id) {
        $check = $conn->query("SELECT COUNT(*) as count FROM sessions WHERE room = $room_id AND session_status IN ('Scheduled', 'Ongoing')");
        $row = $check->fetch_assoc();
        if ((int)$row['count'] === 0) $available[] = $room_id;
    }
    return $available;
}

$clusters = run_kmeans($conn);
?>

<script>
const availableRooms = {
  Partner: <?= json_encode(getAvailableRooms($conn, 'Partner')) ?>,
  Collab: <?= json_encode(getAvailableRooms($conn, 'Collab')) ?>
};

document.addEventListener('DOMContentLoaded', () => {
  const checkboxes = document.querySelectorAll('input[type="checkbox"]');
  const roomSelectContainer = document.getElementById('room-select-container');
  const dropdown = document.getElementById('new_room');

  checkboxes.forEach(cb => {
    cb.addEventListener('change', () => {
      const selected = Array.from(document.querySelectorAll('input[type="checkbox"]:checked'));

      if (selected.length >= 2) {
        const types = selected.map(cb => JSON.parse(cb.value).session_type);

        const allSameType = types.every(t => t === types[0]);
        let targetType = null;

        if (allSameType && types[0] === 'Solo') {
          targetType = selected.length === 2 ? 'Partner' : 'Collab';
        } else if (allSameType && types[0] === 'Partner') {
          targetType = 'Collab';
        } else if (allSameType && types[0] === 'Collab') {
          targetType = 'Collab';
        } else {
          alert("Please select sessions of the same type.");
          roomSelectContainer.style.display = 'none';
          dropdown.innerHTML = '';
          return;
        }

        const rooms = availableRooms[targetType] || [];

        if (rooms.length > 0) {
          dropdown.innerHTML = rooms.map(r => `<option value="${r}">${r}</option>`).join('');
          roomSelectContainer.style.display = 'block';
        } else {
          dropdown.innerHTML = '';
          roomSelectContainer.style.display = 'none';
          alert(`No available ${targetType} rooms at the moment.`);
        }
      } else {
        roomSelectContainer.style.display = 'none';
        dropdown.innerHTML = '';
      }
    });
  });
});

</script>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Possible Matches</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body { 
      background: #2d2d2d; 
      color: white; 
      font-family: Arial; 
      margin: 0; 
    }
    .sidebar {
      width: 60px;
      background-color: orange; 
      height: 100vh;
      position: fixed; 
      border-top-right-radius: 25px;
      display: flex; 
      flex-direction: column; 
      align-items: center;
      padding-top: 20px; 
      gap: 30px;
    }
    .sidebar i { 
      color: white; 
      font-size: 24px; 
      cursor: pointer; 
    }
    .content {
    margin-left: 70px; 
    padding: 20px; 
  }
    h2 { 
    color: orange; 
  }
  table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  background-color: #383838;
  border-radius: 10px;
  overflow: hidden;
}

th {
  background-color: #505050;
  color: orange;
  padding: 12px;
  text-align: center;
  font-weight: bold;
  border-bottom: 2px solid #666;
}

td {
  background-color: #444;
  color: #fff;
  padding: 10px;
  text-align: center;
  border-bottom: 1px solid #555;
}

tr:hover td {
  background-color: #555;
  transition: background-color 0.2s ease-in-out;
}

.scroll {
  max-height: 300px;
  overflow-y: auto;
  border-radius: 10px;
  border: 1px solid #666;
  margin-bottom: 10px;
}

input[type="checkbox"] {
  transform: scale(1.2);
  cursor: pointer;
}

button {
  padding: 10px 20px;
  background: linear-gradient(to right, orange, #ff9900);
  color: white;
  border: none;
  border-radius: 8px;
  font-weight: bold;
  font-size: 15px;
  cursor: pointer;
  margin-top: 10px;
  box-shadow: 0 4px 8px rgba(255, 165, 0, 0.3);
  transition: all 0.3s ease;
}

button:hover {
  background: linear-gradient(to right, #ff9900, orange);
  transform: translateY(-2px);
  box-shadow: 0 6px 12px rgba(255, 165, 0, 0.4);
}

button:active {
  transform: scale(0.98);
  box-shadow: 0 3px 6px rgba(255, 165, 0, 0.2);
}

select { 
      margin-top: 10px; 
      padding: 5px; 
    }
    #new_room {
  width: 220px;
  padding: 10px 12px;
  background-color: #2d2d2d;
  color: white;
  border: 2px solid orange;
  border-radius: 8px;
  appearance: none;
  font-size: 16px;
  outline: none;
  transition: border-color 0.3s, box-shadow 0.3s;
  box-shadow: inset 0 0 5px rgba(255, 165, 0, 0.3);
  margin-top: 10px;
}

/* Arrow styling for WebKit */
#new_room::-webkit-scrollbar {
  width: 8px;
}
#new_room:focus {
  border-color: #ff9900;
  box-shadow: 0 0 8px rgba(255, 165, 0, 0.5);
}

/* Optional: Add a caret icon manually */
#new_room {
  background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 4 5'%3E%3Cpath fill='orange' d='M2 0L0 2h4zm0 5L0 3h4z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 10px center;
  background-size: 10px;
}



  </style>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const checkboxes = document.querySelectorAll('input[type="checkbox"]');
  const roomSelectContainer = document.getElementById('room-select-container');
  const dropdown = document.getElementById('new_room');

  checkboxes.forEach(cb => {
    cb.addEventListener('change', () => {
      const selected = Array.from(document.querySelectorAll('input[type="checkbox"]:checked'));

      if (selected.length >= 2) {
        const sessionTypes = selected.map(cb => JSON.parse(cb.value).session_type);

        let type = null;

        // Handle specific combination rules
        if (sessionTypes.every(t => t === 'Solo')) {
          type = selected.length === 2 ? 'Partner' : 'Collab';
        } else if (sessionTypes.every(t => t === 'Partner') && selected.length === 2) {
          type = 'Collab';
        } else if (sessionTypes.every(t => t === 'Collab')) {
          type = 'Collab';
        } else {
          alert("Please select compatible sessions: all Solo, or all Partner (2 only), or all Collab.");
          roomSelectContainer.style.display = 'none';
          dropdown.innerHTML = '';
          return;
        }

        const rooms = availableRooms[type] || [];

        if (rooms.length > 0) {
          dropdown.innerHTML = rooms.map(r => `<option value="${r}">${r}</option>`).join('');
          roomSelectContainer.style.display = 'block';
        } else {
          dropdown.innerHTML = '';
          roomSelectContainer.style.display = 'none';
          alert(`No available ${type} rooms at the moment.`);
        }
      } else {
        roomSelectContainer.style.display = 'none';
        dropdown.innerHTML = '';
      }
    });
  });
}); 
</script>


</head>
<body>
<div class="sidebar">
<a href="main.php"><i class="fas fa-home" title="Main"></i>
  <a href="schedule-session.php"><i class="fas fa-calendar-plus" title="Set Appointment"></i></a>
  <a href="appointments.php" class="dashboard-icon"> <i class="fas fa-calendar-alt" title= "Upcoming Appointments"></i> </a>
  <a href="kmeans.php"><i class="fas fa-envelope" title="Clusters"></i></a>
  <a href="rooms.php"><i class="fas fa-door-open" title="Rooms"></i></a>
  <a href="settings.php"><i class="fas fa-cog" title="Settings"></i></a>
  <a href="logout.php"><i class="fas fa-sign-out-alt" title="Logout"></i></a>
 
</div>

  <div class="content">
  <h2>Possible Matches</h2>
  <form method="POST" action="transfer_sessions.php" onsubmit="return confirmTransfer()">
    <?php
    $hasMatchableClusters = false;
    foreach ($clusters as $key => $cluster):
        if (count($cluster) <= 1) continue;
        $hasMatchableClusters = true;
        $parts = explode('_', $key);
        $formatted = date("F j, Y", strtotime($parts[0])) . ' ' .
                    date("g:i A", strtotime($parts[1])) . ' to ' .
                    date("g:i A", strtotime($parts[2])) . ' ' . $parts[3];
    ?>
      <div class="cluster-box">
        <h3 style="color: #00ffcc;">Cluster: <?= $formatted ?> [ <?= count($cluster) ?> sessions ]</h3>
        <div class="scroll">
          <table>
            <tr><th>Select</th><th>Room Id</th><th>Type</th><th>Cost</th><th>Topic</th><th>Study Goal</th><th>Participants</th><th>Email</th><th>Compatibility</th></tr>
            <?php
              $base = $cluster[0];
              $totalMatch = 0;
              $countMatch = 0;

              foreach ($cluster as $i => $row) {
                  if ($i === 0) continue;
                  $totalMatch += calculateMatchPercentage($base, $row);
                  $countMatch++;
              }

              $averageMatch = $countMatch > 0 ? round($totalMatch / $countMatch) : 100;
            ?>

            <?php foreach ($cluster as $i => $row): ?>
              <tr>
                <td><input type="checkbox" name="selected[]" value='<?= json_encode($row) ?>'></td>
                <td><?= $row['room_id'] ?></td>
                <td><?= $row['session_type'] ?></td>
                <td>₱<?= $row['cost'] ?></td>
                <td><?= htmlspecialchars($row['topic']) ?></td>
                <td><?= htmlspecialchars($row['study_goal']) ?></td>
                <td><?= htmlspecialchars(str_replace(',', ', ', str_replace(['[', ']', '"'], '', $row['participants']))) ?></td>

                <td><?= htmlspecialchars($row['email']) ?></td>
                <?php if ($i === 0): ?>
                  <td rowspan="<?= count($cluster) ?>" style="text-align:center; font-weight:bold;">
                    <?= $averageMatch ?>%
                  </td>
                <?php endif; ?>
              </tr>
            <?php endforeach; ?>
          </table>
        </div>
      </div>
    <?php endforeach; ?>

    <?php if (!$hasMatchableClusters): ?>
      <p style="text-align:center; margin-top:100px; font-size:18px; color:orange;">
        No matched sessions as of now.
      </p>
    <?php endif; ?>

    <div id="room-select-container" style="display:none">
      <label for="new_room">Select Available Room:</label><br>
      <select id="new_room" name="new_room" required></select>
    </div>

    <button type="submit">Match Selected</button>
  </form>
</div>

</body>
</html>
