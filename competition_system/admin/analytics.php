<?php
session_start();
include('../includes/db.php');

// Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get filter selection from URL
$selected_comp = isset($_GET['comp_id']) ? $_GET['comp_id'] : '';

// 1. Fetch all competitions for the filter dropdown
$comps = $pdo->query("SELECT * FROM competitions ORDER BY name ASC")->fetchAll();

// FIX: Define totalComps by counting the results from the competitions table
$totalComps = count($comps);

/** 2. DYNAMIC SQL LOGIC BASED ON FILTER **/
$where_clause = "";
$params = [];

if ($selected_comp != "") {
    $where_clause = " WHERE p.comp_id = ? ";
    $params = [$selected_comp];
}

// Stats Cards Logic
$totalParticipantsStmt = $pdo->prepare("SELECT COUNT(*) FROM participants p" . ($selected_comp ? " WHERE comp_id = ?" : ""));
$totalParticipantsStmt->execute($params);
$totalParticipants = $totalParticipantsStmt->fetchColumn();

$avgScoreStmt = $pdo->prepare("SELECT AVG(s.score_value) FROM scores s JOIN participants p ON s.participant_id = p.id" . $where_clause);
$avgScoreStmt->execute($params);
$avgScore = $avgScoreStmt->fetchColumn() ?: 0;

$topScoreStmt = $pdo->prepare("SELECT MAX(s.score_value) FROM scores s JOIN participants p ON s.participant_id = p.id" . $where_clause);
$topScoreStmt->execute($params);
$topScore = $topScoreStmt->fetchColumn() ?: 0;

// Chart 1: Top 10 Participants
$stmtTop = $pdo->prepare("SELECT p.name, s.score_value FROM scores s 
                        JOIN participants p ON s.participant_id = p.id 
                        $where_clause ORDER BY s.score_value DESC LIMIT 10");
$stmtTop->execute($params);
$topP = $stmtTop->fetchAll(PDO::FETCH_ASSOC);

// Chart 2: Score Distribution
$dist90Stmt = $pdo->prepare("SELECT COUNT(*) FROM scores s JOIN participants p ON s.participant_id = p.id $where_clause AND s.score_value >= 90");
$dist90Stmt->execute($params); $dist90 = $dist90Stmt->fetchColumn();

$dist80Stmt = $pdo->prepare("SELECT COUNT(*) FROM scores s JOIN participants p ON s.participant_id = p.id $where_clause AND s.score_value >= 80 AND s.score_value < 90");
$dist80Stmt->execute($params); $dist80 = $dist80Stmt->fetchColumn();

$distUnder80Stmt = $pdo->prepare("SELECT COUNT(*) FROM scores s JOIN participants p ON s.participant_id = p.id $where_clause AND s.score_value < 80");
$distUnder80Stmt->execute($params); $distUnder80 = $distUnder80Stmt->fetchColumn();

// Chart 3: Performance Trend
if (!$selected_comp) {
    $stmtTrend = $pdo->query("SELECT c.name as label, AVG(s.score_value) as val FROM competitions c JOIN participants p ON c.id = p.comp_id JOIN scores s ON p.id = s.participant_id GROUP BY c.id");
    $trendLabel = "Average Score per Competition";
} else {
    $stmtTrend = $pdo->prepare("SELECT p.name as label, s.score_value as val FROM scores s JOIN participants p ON s.participant_id = p.id WHERE p.comp_id = ? ORDER BY s.score_value DESC");
    $stmtTrend->execute($params);
    $trendLabel = "Participant Ranking (Selected Event)";
}
$trendData = $stmtTrend->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Analytics Insights - CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .main { margin-left: 260px; padding: 30px; width: calc(100% - 260px); }
        .sidebar { z-index: 1000; }
        .stat-card { color: white; padding: 25px; border-radius: 15px; min-height: 120px; position: relative; overflow: hidden; }
        .stat-card h6 { font-size: 0.9rem; text-transform: uppercase; opacity: 0.8; font-weight: bold; }
        .stat-card h3 { font-size: 2rem; font-weight: 800; margin: 0; }
        .blue { background: linear-gradient(45deg, #0d6efd, #0a58ca); }
        .green { background: linear-gradient(45deg, #198754, #146c43); }
        .orange { background: linear-gradient(45deg, #fd7e14, #d96601); }
        .dark { background: linear-gradient(45deg, #212529, #343a40); }
        .card { border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        @media print { .sidebar, .filter-section, .btn-print { display: none; } .main { margin-left: 0; width: 100%; } }
    </style>
</head>

<body class="bg-light flex">

<!-- SIDEBAR -->
<div class="sidebar w-64 h-screen bg-slate-900 text-white flex flex-col fixed shadow-xl">
    <div class="p-6 text-2xl font-bold border-b border-slate-700 flex items-center gap-3"><i class="fas fa-trophy text-blue-400"></i> CMS</div>
    <nav class="flex-1 p-4 space-y-4 mt-4">
        <a href="dashboard.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="manage_competitions.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none"><i class="fas fa-list-ul"></i> Competitions</a>
        <a href="manage_participants.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none"><i class="fas fa-users"></i> Participants</a>
        <a href="score_entry.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none"><i class="fas fa-pencil-alt"></i> Scores</a>
        <a href="leaderboard.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none"><i class="fas fa-medal"></i> Leaderboard</a>
        <a href="analytics.php" class="flex items-center gap-4 p-3 bg-blue-600 rounded-lg transition text-white text-decoration-none font-bold"><i class="fas fa-chart-pie"></i> Analytics</a>
        <a href="../logout.php" class="flex items-center gap-4 p-3 hover:bg-red-600 rounded-lg transition mt-10 text-red-400 text-decoration-none font-bold"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</div>

<!-- MAIN CONTENT -->
<div class="main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-slate-800">Analytics Insights</h2>
        <button onclick="window.print()" class="btn btn-outline-primary btn-print"><i class="fas fa-print"></i> Print PDF</button>
    </div>

    <!-- FILTER -->
    <div class="card p-4 mb-4 shadow-sm filter-section">
        <form method="GET" class="row align-items-end">
            <div class="col-md-6">
                <label class="form-label small fw-bold text-muted uppercase tracking-wider">Filter by Competition</label>
                <select name="comp_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- All Competitions (Overview) --</option>
                    <?php foreach($comps as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($selected_comp == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 text-end">
                <p class="small text-muted italic mb-0">Showing data for: <strong><?= $selected_comp ? "Specific Event" : "Global System" ?></strong></p>
            </div>
        </form>
    </div>

    <!-- STATS CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="stat-card blue"><h6>Participants</h6><h3><?= $totalParticipants ?></h3></div></div>
        <div class="col-md-3"><div class="stat-card green"><h6>Avg Score</h6><h3><?= number_format($avgScore, 1) ?>%</h3></div></div>
        <div class="col-md-3"><div class="stat-card orange"><h6>Competitions</h6><h3><?= $selected_comp ? '1' : $totalComps ?></h3></div></div>
        <div class="col-md-3"><div class="stat-card dark"><h6>Top Score</h6><h3><?= $topScore ?></h3></div></div>
    </div>

    <!-- CHARTS -->
    <div class="row g-4">
        <div class="col-md-6"><div class="card p-4"><h5>Top Participants</h5><canvas id="topChart"></canvas></div></div>
        <div class="col-md-6"><div class="card p-4"><h5><?= $trendLabel ?></h5><canvas id="trendChart"></canvas></div></div>
        <div class="col-md-6"><div class="card p-4"><h5>Score Distribution</h5><canvas id="distChart"></canvas></div></div>
        <div class="col-md-6"><div class="card p-4"><h5>Participation Share</h5><canvas id="partChart"></canvas></div></div>
    </div>
</div>

<script>
const commonOptions = { responsive: true, plugins: { legend: { position: 'bottom' } } };

/* 1. TOP PARTICIPANTS */
new Chart(document.getElementById('topChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($topP, 'name')) ?>,
        datasets: [{ label: 'Score', data: <?= json_encode(array_column($topP, 'score_value')) ?>, backgroundColor: '#0d6efd', borderRadius: 5 }]
    },
    options: commonOptions
});

/* 2. TREND CHART */
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode(array_column($trendData, 'label')) ?>,
        datasets: [{ label: 'Performance', data: <?= json_encode(array_column($trendData, 'val')) ?>, borderColor: '#198754', tension: 0.3, fill: true, backgroundColor: 'rgba(25, 135, 84, 0.1)' }]
    },
    options: commonOptions
});

/* 3. DISTRIBUTION */
new Chart(document.getElementById('distChart'), {
    type: 'pie',
    data: {
        labels: ['High (90+)', 'Mid (80-89)', 'Low (<80)'],
        datasets: [{ data: [<?= $dist90 ?>, <?= $dist80 ?>, <?= $distUnder80 ?>], backgroundColor: ['#198754', '#0d6efd', '#fd7e14'] }]
    },
    options: commonOptions
});

/* 4. PARTICIPATION */
new Chart(document.getElementById('partChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($comps, 'name')) ?>,
        datasets: [{ 
            data: <?= json_encode(array_map(function($c) use ($pdo) {
                return $pdo->query("SELECT COUNT(*) FROM participants WHERE comp_id = ".$c['id'])->fetchColumn();
            }, $comps)) ?>,
            backgroundColor: ['#0d6efd', '#198754', '#fd7e14', '#212529', '#6f42c1', '#d63384']
        }]
    },
    options: commonOptions
});
</script>
</body>
</html>