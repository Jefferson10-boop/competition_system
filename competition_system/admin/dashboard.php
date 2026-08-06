<?php
session_start();
include('../includes/db.php');

// Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

/** 1. FETCH DYNAMIC STATISTICS **/
$totalCompetitions = $pdo->query("SELECT COUNT(*) FROM competitions")->fetchColumn();
$totalParticipants = $pdo->query("SELECT COUNT(*) FROM participants")->fetchColumn();
$totalScores = $pdo->query("SELECT COUNT(*) FROM scores")->fetchColumn();
$maxScore = $pdo->query("SELECT MAX(score_value) FROM scores")->fetchColumn() ?: 0;

/** 2. FETCH DATA FOR THE CHART (Competition Performance) **/
// This groups the scores by competition so the chart is individualized
$chartQuery = $pdo->query("SELECT c.name, AVG(s.score_value) as avg_score 
                           FROM competitions c 
                           JOIN participants p ON c.id = p.comp_id 
                           JOIN scores s ON p.id = s.participant_id 
                           GROUP BY c.id LIMIT 5");
$chartData = $chartQuery->fetchAll(PDO::FETCH_ASSOC);

$labels = [];
$data = [];
foreach($chartData as $row) {
    $labels[] = $row['name'];
    $data[] = number_format($row['avg_score'], 1);
}

/** 3. FETCH RECENT COMPETITIONS FOR THE TABLE **/
$recentComps = $pdo->query("SELECT * FROM competitions ORDER BY event_date DESC LIMIT 5")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CMS</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Tailwind (for Sidebar consistency) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .main-content { margin-left: 250px; padding: 30px; width: calc(100% - 250px); }
        .card-box { border-radius: 15px; padding: 25px; color: white; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: 0.3s; }
        .card-box:hover { transform: translateY(-5px); }
        .bg-blue { background: linear-gradient(45deg, #0d6efd, #0a58ca); }
        .bg-green { background: linear-gradient(45deg, #198754, #146c43); }
        .bg-orange { background: linear-gradient(45deg, #fd7e14, #d96601); }
        .bg-darkblue { background: linear-gradient(45deg, #6f42c1, #59359a); }
        .sidebar { z-index: 1000; }
    </style>
</head>

<body class="bg-light flex">

<!-- ================= SIDEBAR (bg-slate-900) ================= -->
<div class="sidebar w-64 h-screen bg-slate-900 text-white flex flex-col fixed shadow-xl">
    <div class="p-6 text-2xl font-bold border-b border-slate-700 flex items-center gap-3">
        <i class="fas fa-trophy text-blue-400"></i> CMS
    </div>
    <nav class="flex-1 p-4 space-y-4 mt-4">
        <a href="dashboard.php" class="flex items-center gap-4 p-3 bg-blue-600 rounded-lg transition text-white text-decoration-none">
            <i class="fas fa-chart-line"></i> Dashboard
        </a>
        <a href="manage_competitions.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none">
            <i class="fas fa-list-ul"></i> Competitions
        </a>
        <a href="manage_participants.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none">
            <i class="fas fa-users"></i> Participants
        </a>
        <a href="score_entry.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none">
            <i class="fas fa-pencil-alt"></i> Scores
        </a>
        <a href="leaderboard.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none">
            <i class="fas fa-medal"></i> Leaderboard
        </a>
        <a href="analytics.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none">
            <i class="fas fa-chart-pie"></i> Analytics
        </a>
        <a href="reports.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none">
            <i class="fas fa-file-alt"></i> Reports
        </a>
        <a href="../logout.php" class="flex items-center gap-4 p-3 hover:bg-red-600 rounded-lg transition mt-10 text-red-400 text-decoration-none font-bold">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</div>

<!-- ================= MAIN CONTENT ================= -->
<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold text-slate-800">Administrator Dashboard</h2>
        <span class="badge bg-white text-dark border shadow-sm px-3 py-2 italic text-muted">System Live Status</span>
    </div>

    <!-- ================= STATS CARDS ================= -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card-box bg-blue">
                <small class="text-uppercase fw-bold opacity-75">Competitions</small>
                <h2 class="fw-black mb-0"><?= $totalCompetitions ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-box bg-green">
                <small class="text-uppercase fw-bold opacity-75">Participants</small>
                <h2 class="fw-black mb-0"><?= $totalParticipants ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-box bg-orange">
                <small class="text-uppercase fw-bold opacity-75">Scores Logged</small>
                <h2 class="fw-black mb-0"><?= $totalScores ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-box bg-darkblue">
                <small class="text-uppercase fw-bold opacity-75">Top Score</small>
                <h2 class="fw-black mb-0"><?= $maxScore ?></h2>
            </div>
        </div>
    </div>

    <!-- ================= CHART & ACTIONS ================= -->
    <div class="row mt-5 g-4">
        <div class="col-md-8">
            <div class="card p-4 border-0 shadow-sm rounded-4">
                <h5 class="fw-bold mb-4 text-muted uppercase text-xs">Individual Competition Averages</h5>
                <canvas id="barChart" height="150"></canvas>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 border-0 shadow-sm rounded-4 h-100">
                <h5 class="fw-bold mb-4 text-muted uppercase text-xs">Management Shortcuts</h5>
                <div class="d-grid gap-3">
                    <a href="manage_competitions.php" class="btn btn-primary py-2 fw-bold shadow-sm">
                       <i class="fas fa-plus me-2"></i> Add Competition
                    </a>
                    <a href="manage_participants.php" class="btn btn-success py-2 fw-bold shadow-sm">
                       <i class="fas fa-user-plus me-2"></i> Add Participant
                    </a>
                    <a href="score_entry.php" class="btn btn-warning py-2 fw-bold shadow-sm text-white">
                       <i class="fas fa-star me-2"></i> Record Score
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= RECENT COMPETITIONS TABLE ================= -->
    <div class="card mt-5 p-4 border-0 shadow-sm rounded-4">
        <h5 class="fw-bold mb-4 text-muted uppercase text-xs">Recent Event Activity</h5>

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="border-0">Competition Name</th>
                    <th class="border-0">Event Date</th>
                    <th class="border-0 text-center">Status</th>
                    <th class="border-0 text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recentComps as $comp): ?>
                <tr>
                    <td class="fw-bold text-slate-700"><?= htmlspecialchars($comp['name']) ?></td>
                    <td class="text-muted italic"><?= $comp['event_date'] ?></td>
                    <td class="text-center">
                        <span class="badge rounded-pill bg-primary px-3 uppercase text-[10px] tracking-widest">
                            <?= $comp['status'] ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="view_competition.php?id=<?= $comp['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            View Individual Data
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- ================= DYNAMIC CHART SCRIPT ================= -->
<script>
const ctx = document.getElementById('barChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Avg Performance %',
            data: <?= json_encode($data) ?>,
            backgroundColor: '#0d6efd',
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, max: 100 } }
    }
});
</script>

</body>
</html>