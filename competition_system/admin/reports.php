<?php
session_start();
include('../includes/db.php');

// Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get the selected competition ID from the URL
$selected_comp = isset($_GET['comp_id']) ? $_GET['comp_id'] : '';

// 1. Fetch all competitions for the dropdown menu
$comps = $pdo->query("SELECT * FROM competitions ORDER BY event_date DESC")->fetchAll();

// 2. If a competition is selected, fetch its specific summary and participant list
$summary = null;
$list = [];
if ($selected_comp) {
    // Fetch Summary Stats for the specific competition
    $stmt = $pdo->prepare("SELECT 
        c.name as comp_name, 
        c.category,
        c.event_date,
        COUNT(p.id) as total_p, 
        AVG(s.score_value) as avg_score,
        MAX(s.score_value) as top_score
        FROM competitions c 
        LEFT JOIN participants p ON c.id = p.comp_id 
        LEFT JOIN scores s ON p.id = s.participant_id 
        WHERE c.id = ?");
    $stmt->execute([$selected_comp]);
    $summary = $stmt->fetch();

    // Fetch Full List of scores for this specific competition
    $stmtList = $pdo->prepare("SELECT p.name, s.score_value, s.remarks 
                               FROM participants p 
                               JOIN scores s ON p.id = s.participant_id 
                               WHERE p.comp_id = ? 
                               ORDER BY s.score_value DESC");
    $stmtList->execute([$selected_comp]);
    $list = $stmtList->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Competition Reports - CMS</title>
    <!-- Bootstrap & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .main-content { margin-left: 260px; padding: 40px; width: calc(100% - 260px); }
        .sidebar { z-index: 1000; }
        .report-card { border-radius: 20px; border: 2px solid #f1f5f9; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .stat-box { background: #f8fafc; border-radius: 12px; padding: 20px; text-align: center; }
        
        /* PRINT STYLES: This makes the report look professional on paper */
        @media print {
            .sidebar, .no-print, .btn-print-action { display: none !important; }
            .main-content { margin-left: 0; padding: 0; width: 100%; }
            .report-card { border: none; box-shadow: none; }
            body { background: white; }
        }
    </style>
</head>

<body class="bg-light flex">

<!-- SIDEBAR (bg-slate-900) -->
<div class="sidebar w-64 h-screen bg-slate-900 text-white flex flex-col fixed shadow-xl no-print">
    <div class="p-6 text-2xl font-bold border-b border-slate-700 flex items-center gap-3">
        <i class="fas fa-trophy text-white"></i> CMS
    </div>
    <nav class="flex-1 p-4 space-y-4 mt-4">
        <a href="dashboard.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none">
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
        <a href="reports.php" class="flex items-center gap-4 p-3 bg-blue-600 rounded-lg transition text-white text-decoration-none font-bold">
            <i class="fas fa-file-alt"></i> Reports
        </a>
        <a href="../logout.php" class="flex items-center gap-4 p-3 hover:bg-red-600 rounded-lg transition mt-10 text-red-400 text-decoration-none font-bold">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    
    <!-- Selection Area (Hidden on Print) -->
    <div class="no-print mb-10">
        <h2 class="fw-bold text-slate-800 mb-2">Report Generator</h2>
        <p class="text-muted mb-4">Choose a competition to generate a printable summary report.</p>
        
        <div class="bg-white p-4 rounded-3xl shadow-sm border flex gap-4 align-items-center">
            <form method="GET" class="d-flex gap-3 w-100">
                <select name="comp_id" class="form-select form-select-lg border-0 bg-light" required>
                    <option value="">-- Select Individual Competition --</option>
                    <?php foreach($comps as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($selected_comp == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?> (<?= $c['event_date'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary px-5 fw-bold">Generate Report</button>
            </form>
        </div>
    </div>

    <!-- Printable Report Section -->
    <?php if($summary && $summary['comp_name']): ?>
    <div class="bg-white p-5 report-card">
        
        <!-- Report Header -->
        <div class="text-center mb-10">
            <div class="mb-3 text-primary"><i class="fas fa-trophy fa-3x"></i></div>
            <h1 class="display-5 fw-black text-uppercase tracking-tighter mb-1"><?= htmlspecialchars($summary['comp_name']) ?></h1>
            <p class="text-muted fw-bold italic">Category: <?= htmlspecialchars($summary['category']) ?> | Date: <?= $summary['event_date'] ?></p>
            <div class="mt-2"><span class="badge bg-dark px-3 py-2 uppercase tracking-widest text-[10px]">Official Performance Summary</span></div>
        </div>

        <!-- Summary Statistics Grid -->
        <div class="row g-4 mb-10">
            <div class="col-md-4">
                <div class="stat-box">
                    <p class="text-uppercase small fw-bold text-muted mb-1">Participants</p>
                    <h2 class="fw-black text-slate-800 mb-0"><?= $summary['total_p'] ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box border-start border-end">
                    <p class="text-uppercase small fw-bold text-muted mb-1">Class Average</p>
                    <h2 class="fw-black text-blue-600 mb-0"><?= number_format($summary['avg_score'], 1) ?>%</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box">
                    <p class="text-uppercase small fw-bold text-muted mb-1">Highest Score</p>
                    <h2 class="fw-black text-green-600 mb-0"><?= number_format($summary['top_score'], 1) ?></h2>
                </div>
            </div>
        </div>

        <!-- Detailed List -->
        <div class="mb-10">
            <h5 class="fw-bold mb-4 border-bottom pb-2 uppercase text-muted small">Participant Ranking & Breakdown</h5>
            <table class="table table-bordered align-middle">
                <thead class="table-light text-center small uppercase fw-bold">
                    <tr>
                        <th width="100">Rank</th>
                        <th class="text-start">Full Name</th>
                        <th width="150">Score</th>
                        <th width="150">Result</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $rank = 1; foreach($list as $row): ?>
                    <tr>
                        <td class="text-center fw-bold">#<?= $rank++ ?></td>
                        <td class="fw-bold ps-4"><?= htmlspecialchars($row['name']) ?></td>
                        <td class="text-center font-monospace fw-bold text-primary"><?= number_format($row['score_value'], 1) ?></td>
                        <td class="text-center">
                            <?php if($row['score_value'] >= 50): ?>
                                <span class="text-success fw-bold small"><i class="fas fa-check-circle me-1"></i> PASS</span>
                            <?php else: ?>
                                <span class="text-danger fw-bold small"><i class="fas fa-times-circle me-1"></i> FAIL</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Footer for Signing -->
        <div class="mt-20 row pt-5 border-top italic text-muted small">
            <div class="col-6">
                <p>Report Generated: <?= date('Y-m-d H:i:s') ?></p>
                <p>System: CMS Leaderboard Analytics Module</p>
            </div>
            <div class="col-6 text-end">
                <div class="mb-4">__________________________</div>
                <p class="fw-bold">Administrator Signature</p>
            </div>
        </div>

        <!-- Floating Print Button (Hidden on Print) -->
        <div class="text-center mt-5 no-print">
            <button onclick="window.print()" class="btn btn-dark px-5 py-3 rounded-pill fw-bold shadow-lg">
                <i class="fas fa-print me-2"></i> Print Official Report
            </button>
        </div>

    </div>
    <?php else: ?>
        <!-- Initial Empty State -->
        <div class="text-center py-20 bg-white rounded-4 border-dashed border-2">
            <i class="fas fa-file-invoice fa-4x text-light mb-3"></i>
            <h4 class="text-muted">No Competition Selected</h4>
            <p class="text-slate-400">Please choose a competition from the dropdown above to view the summary.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>