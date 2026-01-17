<?php
// monthly_reports_enhanced.php
// Place this file in the same folder as your db.php and open in browser via XAMPP.
// Requirements: db.php should provide $conn (mysqli connection).

include "db.php";
if (!isset($conn)) die("db.php must set \$conn (mysqli connection).");

// -------- CONFIG & INPUT ----------
date_default_timezone_set('Asia/Manila');
if (isset($_GET['month']) && preg_match('/^\d{4}-\d{2}$/', $_GET['month'])) {
    $selectedMonth = $_GET['month']; // format YYYY-MM
} else {
    $selectedMonth = date("Y-m");
}
$monthStartDate = $selectedMonth . "-01";
$monthEndDate = date("Y-m-t", strtotime($monthStartDate));

// helpers to produce full-day datetimes for BETWEEN queries
function dayStart($d) { return $d . " 00:00:00"; }
function dayEnd($d)   { return $d . " 23:59:59"; }

// -------- DATA GATHERING ----------
// total sales for month (using created_at)
$sqlSales = $conn->query("
    SELECT COALESCE(SUM(cost),0) AS total_sales
    FROM sessions
    WHERE created_at BETWEEN '" . $conn->real_escape_string(dayStart($monthStartDate)) . "' AND '" . $conn->real_escape_string(dayEnd($monthEndDate)) . "'
");
$totalSalesMonth = (float)($sqlSales->fetch_assoc()['total_sales'] ?? 0);

// count sessions for month by type
function countTypeRange($conn, $type, $start, $end) {
    $typeEsc = $conn->real_escape_string($type);
    $q = $conn->query("
        SELECT COUNT(*) AS c
        FROM sessions
        WHERE session_type = '{$typeEsc}'
          AND created_at BETWEEN '{$conn->real_escape_string(dayStart($start))}' AND '{$conn->real_escape_string(dayEnd($end))}'
    ");
    return (int)($q->fetch_assoc()['c'] ?? 0);
}

$soloMonth    = countTypeRange($conn, "Solo", $monthStartDate, $monthEndDate);
$partnerMonth = countTypeRange($conn, "Partner", $monthStartDate, $monthEndDate);
$collabMonth  = countTypeRange($conn, "Collab", $monthStartDate, $monthEndDate);

// total sessions this month
$totalSessionsMonth = $soloMonth + $partnerMonth + $collabMonth;

 // ---------- STRICT 4 WEEKS + OPTIONAL WEEK 5 ----------
$weeks = [];
$monthDays = (int)date("t", strtotime($monthStartDate));
$maxWeeks = ($monthDays > 28 ? 5 : 4); // 5 weeks only if a month has 29–31 days

$weekIndex = 1;
$startTs = strtotime($monthStartDate);
$monthEndTs = strtotime($monthEndDate);

while ($weekIndex <= $maxWeeks) {

    // Start of week
    $weekStartTs = ($weekIndex == 1)
        ? $startTs
        : strtotime("+1 day", $weekEndTs);

    // If beyond month → stop
    if ($weekStartTs > $monthEndTs) break;

    // End of week = start + 6 days (7-day block)
    $weekEndTs = strtotime("+6 days", $weekStartTs);

    // Clamp to month end
    if ($weekEndTs > $monthEndTs) $weekEndTs = $monthEndTs;

    // Format dates
    $weekStart = date("Y-m-d", $weekStartTs);
    $weekEnd   = date("Y-m-d", $weekEndTs);

    // Label example: Week 1 (1–7 Nov)
    $startDay = date("j", $weekStartTs);
    $endDay   = date("j", $weekEndTs);
    $monthShortStart = date("M", $weekStartTs);
    $monthShortEnd   = date("M", $weekEndTs);

    if ($monthShortStart === $monthShortEnd) {
        $label = "Week $weekIndex ($startDay-$endDay $monthShortStart)";
    } else {
        $label = "Week $weekIndex ($startDay $monthShortStart – $endDay $monthShortEnd)";
    }

    // Query session counts
    $solo    = countTypeRange($conn, "Solo", $weekStart, $weekEnd);
    $partner = countTypeRange($conn, "Partner", $weekStart, $weekEnd);
    $collab  = countTypeRange($conn, "Collab", $weekStart, $weekEnd);

    // Query weekly sales
    $salesQ = $conn->query("
        SELECT COALESCE(SUM(cost),0) AS s
        FROM sessions
        WHERE created_at BETWEEN '{$conn->real_escape_string(dayStart($weekStart))}'
          AND '{$conn->real_escape_string(dayEnd($weekEnd))}'
    ");
    $sales = (float)($salesQ->fetch_assoc()['s'] ?? 0);

    // Store week
    $weeks[] = [
        'index'      => $weekIndex,
        'week_label' => $label,
        'start'      => date("Y-M-d", strtotime($weekStart)),
        'end'        => date("Y-M-d", strtotime($weekEnd)),
        'solo'       => $solo,
        'partner'    => $partner,
        'collab'     => $collab,
        'sales'      => $sales
    ];

    $weekIndex++;
}

// months dropdown: distinct YYYY-MM from created_at
$monthListRes = $conn->query("
    SELECT DISTINCT DATE_FORMAT(created_at, '%Y-%m') AS m
    FROM sessions
    ORDER BY m DESC
");

// quick stats: best week by sales and most popular type
$bestWeekIndex = null;
$bestWeekSales = 0;
foreach ($weeks as $w) {
    if ($w['sales'] > $bestWeekSales) { $bestWeekSales = $w['sales']; $bestWeekIndex = $w['index']; }
}
$mostPopularType = "N/A";
$typeCounts = [
    'Solo' => $soloMonth,
    'Partner' => $partnerMonth,
    'Collab' => $collabMonth
];
arsort($typeCounts);
if (array_sum($typeCounts) > 0) $mostPopularType = array_key_first($typeCounts);

// helper to format money
function fm($n){ return number_format((float)$n, 0, '.', ','); }

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Enhanced Monthly Reports</title>
<meta name="viewport" content="width=device-width,initial-scale=1" />
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    :root{
        --accent:#ff9b00;
        --accent-light:#ffb84a;
        --card:#ffffff;
        --bg:#f5f7f9;
        --muted:#6f6f6f;

        --radius:16px;
        --radius-small:10px;

        --shadow:0 6px 18px rgba(0,0,0,0.08);
        --shadow-strong:0 8px 28px rgba(0,0,0,0.12);
    }

    body{
        font-family:Inter, Segoe UI, Arial;
        background:#2d2d2d;
        margin:0;
        padding:18px;
        color:#222;
    }

    .container{
        max-width:1100px;
        margin:0 auto;
    }

    header{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        margin-bottom:18px;
    }

    h1{
        margin:0;
        font-size:22px;
        font-weight:700;
        color:var(--accent);
    }

    .controls{
        display:flex;
        gap:10px;
        align-items:center;
    }

    select, button{
        padding:9px 13px;
        border-radius:var(--radius-small);
        border:1px solid #ddd;
        font-size:14px;
        background:white;
    }

    button.primary{
        background:var(--accent);
        color:white;
        border:none;
        cursor:pointer;
        font-weight:600;
        transition:0.2s;
        box-shadow:var(--shadow);
    }

    button.primary:hover{
        background:var(--accent-light);
        box-shadow:var(--shadow-strong);
        transform:translateY(-1px);
    }

    .tiles{
        display:grid;
        grid-template-columns:repeat(4,1fr);
        gap:14px;
        margin-bottom:20px;
    }

    .card{
        background:var(--card);
        border-radius:var(--radius);
        padding:16px;
        box-shadow:var(--shadow);
        transition:0.2s;
    }

    .card:hover{
        transform:translateY(-2px);
        box-shadow:var(--shadow-strong);
    }

    .card h3{
        margin:0 0 8px 0;
        font-size:14px;
        color:var(--muted);
        font-weight:600;
    }

    .card .val{
        font-size:22px;
        font-weight:700;
        color:#111;
    }

    .grid{
        display:grid;
        grid-template-columns:2fr 1fr;
        gap:14px;
    }

    .table-wrap{
        background:var(--card);
        padding:16px;
        border-radius:var(--radius);
        box-shadow:var(--shadow);
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    th,td{
        padding:12px 10px;
        text-align:left;
        border-bottom:1px solid #eee;
        font-size:14px;
    }

    th{
        background:#fafafa;
        color:#444;
        font-weight:700;
        border-top-left-radius:var(--radius-small);
        border-top-right-radius:var(--radius-small);
    }

    .week-badge{
        font-weight:700;
        color:var(--accent);
    }

    .chart-card{
        padding:12px;
    }

    .search-row{
        display:flex;
        gap:8px;
        align-items:center;
        margin-bottom:8px;
    }

    input.search{
        padding:8px 10px;
        border-radius:var(--radius-small);
        border:1px solid #ddd;
        width:220px;
        background:white;
    }

    .actions{
        display:flex;
        gap:8px;
        align-items:center;
    }

    @media (max-width:900px){
        .tiles{ grid-template-columns:repeat(2,1fr); }
        .grid{ grid-template-columns:1fr; }
    }
</style>

</head>
<body>
     

<div class="container">
    <header>
        <a href="main.php" 
   style="
        display:inline-block;
        padding:8px 14px;
        background:#2f855a;
        color:white;
        text-decoration:none;
        border-radius:8px;
        font-size:14px;
        margin-bottom:12px;
        ">
    ← Back to Main
</a>
        <h1>📊 Enhanced Monthly Report — <?= date('F Y', strtotime($selectedMonth . '-01')) ?></h1>
        <div class="controls">
            <form id="monthForm" method="GET" style="display:inline-block;">
                <select name="month" onchange="document.getElementById('monthForm').submit()">
                    <?php while($r = $monthListRes->fetch_assoc()): ?>
                        <option value="<?= $r['m'] ?>" <?= $r['m']==$selectedMonth ? 'selected':'' ?>>
                            <?= date('F Y', strtotime($r['m'].'-01')) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </form>

            <div class="actions">
                <button class="primary" onclick="window.print()">🖨️ Print / Save as PDF</button>
                <button onclick="exportCSV()" title="Download weekly data as CSV">⬇️ Export CSV</button>
                 
            </div>
        </div>
    </header>

    <section class="tiles">
        <div class="card">
            <h3>Total Sales (month)</h3>
            <div class="val">₱<?= fm($totalSalesMonth) ?></div>
            <small style="color:var(--muted)"><?= $totalSessionsMonth ?> sessions this month</small>
        </div>

        <div class="card">
            <h3>Top Week</h3>
            <div class="val"><?= $bestWeekIndex ? "Week $bestWeekIndex" : "N/A" ?></div>
            <small style="color:var(--muted)">Sales: ₱<?= fm($bestWeekSales) ?></small>
        </div>

        <div class="card">
            <h3>Most Popular Type</h3>
            <div class="val"><?= htmlspecialchars($mostPopularType) ?></div>
            <small style="color:var(--muted)">Solo: <?= $soloMonth ?> • Partner: <?= $partnerMonth ?></small>
        </div>

        <div class="card">
            <h3>Monthly Breakdown</h3>
            <div class="val"><?= $soloMonth ?> / <?= $partnerMonth ?> / <?= $collabMonth ?></div>
            <small style="color:var(--muted)">(Solo / Partner / Collab)</small>
        </div>
    </section>

    <div class="grid">
        <div class="table-wrap">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
                <strong>📆 Weekly Breakdown</strong>
                <div>
                    <input id="filterInput" class="search" placeholder="Filter weeks (e.g. Week 2 or 1-7)" onkeyup="filterTable()" />
                </div>
            </div>

            <table id="weeksTable">
                <thead>
                    <tr>
                        <th>Week</th>
                        <th>Solo</th>
                        <th>Partner</th>
                        <th>Collab</th>
                        <th>Sales</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($weeks as $w): ?>
                    <tr>
                        <td><span class="week-badge"><?= htmlspecialchars($w['week_label']) ?></span><br><small style="color:var(--muted)"><?= $w['start'] ?> → <?= $w['end'] ?></small></td>
                        <td><?= $w['solo'] ?></td>
                        <td><?= $w['partner'] ?></td>
                        <td><?= $w['collab'] ?></td>
                        <td>₱<?= fm($w['sales']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card chart-card">
            <strong>Visualization</strong>
            <canvas id="salesChart" style="width:100%;height:260px;margin-top:12px"></canvas>
            <canvas id="typeChart" style="width:100%;height:220px;margin-top:10px"></canvas>
        </div>
    </div>

    <div style="height:28px"></div>
</div>

<script>
// Build charts with data from PHP (embedded safely)
const weeks = <?= json_encode($weeks, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?>;
const salesLabels = weeks.map(w => w.week_label);
const salesData = weeks.map(w => Math.round(w.sales));
const soloData = weeks.map(w => w.solo);
const partnerData = weeks.map(w => w.partner);
const collabData = weeks.map(w => w.collab);

const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: salesLabels,
        datasets: [{
            label: 'Sales (₱)',
            data: salesData,
            backgroundColor: 'rgba(47,133,90,0.85)'
        }]
    },
    options: {
        responsive:true,
        plugins:{ legend:{ display:false } },
        scales:{ y:{ beginAtZero:true } }
    }
});

const ctx2 = document.getElementById('typeChart').getContext('2d');
new Chart(ctx2, {
    type: 'line',
    data: {
        labels: salesLabels,
        datasets: [
            { label: 'Solo', data: soloData, fill:false, tension:0.2, borderColor:'#3182ce' },
            { label: 'Partner', data: partnerData, fill:false, tension:0.2, borderColor:'#dd6b20' },
            { label: 'Collab', data: collabData, fill:false, tension:0.2, borderColor:'#805ad5' }
        ]
    },
    options: { responsive:true, interaction:{mode:'index', intersect:false} }
});

// simple table filter
function filterTable() {
    const q = document.getElementById('filterInput').value.toLowerCase();
    const tbody = document.querySelector('#weeksTable tbody');
    for (const tr of tbody.rows) {
        const txt = tr.textContent.toLowerCase();
        tr.style.display = txt.indexOf(q) > -1 ? '' : 'none';
    }
}

function scrollToTable(){
    document.querySelector('#weeksTable').scrollIntoView({behavior:'smooth'});
}

// export CSV of weeks
function exportCSV(){
    let csv = "Week,Start,End,Solo,Partner,Collab,Sales\r\n";
    for(const w of weeks){
        csv += `"${w.week_label}","${w.start}","${w.end}",${w.solo},${w.partner},${w.collab},${w.sales}\r\n`;
    }
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'weekly_report_<?= $selectedMonth ?>.csv';
    document.body.appendChild(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
}
</script>
</body>
</html>
