<?php
session_start();
include('../includes/db.php');

// Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get the selected competition from the URL (if any)
$selected_comp = isset($_GET['comp_id']) ? $_GET['comp_id'] : '';

// 1. Fetch all competitions for the selection dropdown
$comps = $pdo->query("SELECT * FROM competitions ORDER BY name ASC")->fetchAll();

// 2. Fetch RANKED scores ONLY if a competition is selected
$leaderboard = [];
if ($selected_comp) {
    $sql = "SELECT p.name as p_name, s.score_value 
            FROM scores s 
            JOIN participants p ON s.participant_id = p.id 
            WHERE p.comp_id = ? 
            ORDER BY s.score_value DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$selected_comp]);
    $leaderboard = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Individual Leaderboards - CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .main-content { margin-left: 260px; padding: 30px; width: calc(100% - 260px); }
        .rank-1 { background: #fffde7 !important; border-left: 5px solid #fbc02d; }
        .rank-2 { background: #f5f5f5 !important; border-left: 5px solid #9e9e9e; }
        .rank-3 { background: #fff3e0 !important; border-left: 5px solid #ef6c00; }
        .card { border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    </style>
</head>

<body class="bg-light flex">

<!-- SIDEBAR (bg-slate-900) -->
<div class="sidebar w-64 h-screen bg-slate-900 text-white flex flex-col fixed shadow-xl">
    <div class="p-6 text-2xl font-bold border-b border-slate-700 flex items-center gap-3">
        <i class="fas fa-trophy text-white"></i> CMS
    </div>
    <nav class="flex-1 p-4 space-y-4 mt-4 text-white">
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
        <a href="leaderboard.php" class="flex items-center gap-4 p-3 bg-blue-600 rounded-lg transition text-white text-decoration-none font-bold">
            <i class="fas fa-medal"></i> Leaderboard
        </a>
        <a href="analytics.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none">
            <i class="fas fa-chart-pie"></i> Analytics
        </a>
        <a href="../logout.php" class="flex items-center gap-4 p-3 hover:bg-red-600 rounded-lg transition mt-10 text-red-400 text-decoration-none font-bold">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <h2 class="mb-2 fw-bold text-dark">Competition Leaderboards</h2>
    <p class="text-muted mb-4 italic">Select a competition to view individualized rankings.</p>

    <!-- SELECTOR BOX -->
    <div class="card p-4 mb-4 shadow-sm">
        <form method="GET" class="row g-3 align-items-center">
            <div class="col-md-8">
                <label class="form-label small fw-bold uppercase text-muted">Choose Competition</label>
                <select name="comp_id" class="form-select form-select-lg shadow-sm" onchange="this.form.submit()">
                    <option value="">-- Click to Select Competition --</option>
                    <?php foreach($comps as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($selected_comp == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 text-end d-flex align-items-end h-100">
                <button type="button" class="btn btn-success w-100 py-2 mt-4 shadow-sm" onclick="window.print()">
                    <i class="fas fa-print me-2"></i> Print This Leaderboard
                </button>
            </div>
        </form>
    </div>

    <?php if($selected_comp): ?>
    <!-- SEARCH WITHIN THIS COMPETITION -->
    <div class="mb-3">
        <input type="text" id="searchInput" class="form-control" placeholder="Search participant in this list...">
    </div>

    <!-- INDIVIDUALIZED LEADERBOARD TABLE -->
    <div class="card p-0 overflow-hidden shadow-lg border-t-4 border-blue-600">
        <table class="table table-hover mb-0 text-center align-middle" id="leaderboardTable">
            <thead class="table-dark text-uppercase small tracking-widest">
                <tr>
                    <th class="py-3">Rank</th>
                    <th class="py-3 text-start ps-5">Participant</th>
                    <th class="py-3">Score</th>
                    <th class="py-3">Achievement</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $rank = 1;
                foreach($leaderboard as $row): 
                    $rowClass = "";
                    $badge = $rank . "th";
                    if($rank == 1) { $rowClass = "rank-1"; $badge = "🥇 1st Place"; }
                    elseif($rank == 2) { $rowClass = "rank-2"; $badge = "🥈 2nd Place"; }
                    elseif($rank == 3) { $rowClass = "rank-3"; $badge = "🥉 3rd Place"; }
                ?>
                <tr class="<?= $rowClass ?>">
                    <td class="fw-bold">#<?= $rank ?></td>
                    <td class="text-start ps-5 font-bold text-dark italic">
                        <?= htmlspecialchars($row['p_name']) ?>
                    </td>
                    <td class="fw-black text-blue-700 font-monospace text-xl"><?= number_format($row['score_value'], 1) ?></td>
                    <td><span class="badge rounded-pill bg-white text-dark border px-3 py-2"><?= $badge ?></span></td>
                </tr>
                <?php $rank++; endforeach; ?>
                
                <?php if(empty($leaderboard)) echo "<tr><td colspan='4' class='p-5 text-muted italic'>No scores found for this specific competition.</td></tr>"; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <!-- EMPTY STATE -->
        <div class="text-center p-10 bg-white rounded-4 border-dashed border-2">
            <i class="fas fa-medal fa-4x text-gray-200 mb-3"></i>
            <h4 class="text-gray-400">Please select a competition above to see results.</h4>
        </div>
    <?php endif; ?>
</div>

<script>
    // Local Filter Script
    document.getElementById('searchInput')?.addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelector("#leaderboardTable tbody").rows;
        for (let row of rows) {
            row.style.display = (row.cells[1].textContent.toLowerCase().includes(filter)) ? "" : "none";
        }
    });
</script>

</body>
</html>