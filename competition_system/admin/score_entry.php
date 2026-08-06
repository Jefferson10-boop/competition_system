<?php 
session_start();
include('../includes/db.php'); 

// Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// 1. HANDLE ADD/UPDATE SCORE
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_score'])) {
    $p_id = $_POST['participant_id'];
    $score = $_POST['score_value'];

    // Check if score exists for this participant
    $check = $pdo->prepare("SELECT id FROM scores WHERE participant_id = ?");
    $check->execute([$p_id]);
    
    if ($check->fetch()) {
        $stmt = $pdo->prepare("UPDATE scores SET score_value = ? WHERE participant_id = ?");
        $stmt->execute([$score, $p_id]);
        $success = "Score updated successfully!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO scores (participant_id, score_value) VALUES (?, ?)");
        $stmt->execute([$p_id, $score]);
        $success = "Score recorded successfully!";
    }
}

// 2. HANDLE DELETE SCORE
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM scores WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: score_entry.php");
}

// 3. FETCH DATA FOR DROPDOWNS
$competitions = $pdo->query("SELECT * FROM competitions ORDER BY name ASC")->fetchAll();
$participants = $pdo->query("SELECT p.id, p.name, p.comp_id FROM participants p")->fetchAll();

// 4. FETCH ALL SCORES FOR THE TABLE
$stmt = $pdo->query("SELECT s.id, s.score_value, p.name as p_name, p.id as p_id, c.name as c_name 
                    FROM scores s 
                    JOIN participants p ON s.participant_id = p.id 
                    JOIN competitions c ON p.comp_id = c.id 
                    ORDER BY c.name ASC, s.score_value DESC");
$scores = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Score Management - CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .main { margin-left: 250px; padding: 30px; width: calc(100% - 250px); }
        .sidebar { z-index: 1000; }
        .card { border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .table thead { background: #0d6efd; color: white; }
    </style>
</head>
<body class="bg-light flex">

<!-- SIDEBAR (bg-slate-900) -->
<div class="sidebar w-64 h-screen bg-slate-900 text-white flex flex-col fixed shadow-xl">
    <div class="p-6 text-2xl font-bold border-b border-slate-700 flex items-center gap-3">
        <i class="fas fa-trophy text-blue-400"></i> CMS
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
        <a href="score_entry.php" class="flex items-center gap-4 p-3 bg-blue-600 rounded-lg transition text-white text-decoration-none font-bold">
            <i class="fas fa-pencil-alt"></i> Scores
        </a>
        <a href="leaderboard.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none">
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
<div class="main">
    <h2 class="mb-4 fw-bold text-slate-800">Score Management</h2>

    <!-- SCORE ENTRY FORM -->
    <div class="card p-4 mb-5 shadow-sm">
        <h5 class="fw-bold mb-3 text-primary">Record Individual Performance</h5>
        <?php if(isset($success)) echo "<div class='alert alert-success alert-dismissible fade show'>$success<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>"; ?>

        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Select Participant</label>
                <select name="participant_id" class="form-select" required>
                    <option value="">-- Choose Participant --</option>
                    <?php foreach($participants as $p): 
                        // Show competition name next to participant to avoid confusion
                        $c_name = "";
                        foreach($competitions as $c) if($c['id'] == $p['comp_id']) $c_name = $c['name'];
                    ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (<?= htmlspecialchars($c_name) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Score</label>
                <input type="number" step="0.1" name="score_value" class="form-control" placeholder="0 - 100" required>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" name="save_score" class="btn btn-primary w-100 fw-bold">
                    <i class="fas fa-save me-2"></i> Save
                </button>
            </div>
        </form>
    </div>

    <!-- SCORES TABLE -->
    <div class="card p-0 shadow-sm overflow-hidden">
        <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Recorded Scores</h5>
            <input type="text" id="scoreSearch" class="form-control form-control-sm w-25" placeholder="Search...">
        </div>

        <table class="table table-hover mb-0 align-middle" id="scoreTable">
            <thead>
                <tr>
                    <th class="ps-4">Competition</th>
                    <th>Participant</th>
                    <th class="text-center">Score</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($scores as $s): ?>
                <tr>
                    <td class="ps-4 font-bold text-blue-600 small uppercase"><?= htmlspecialchars($s['c_name']) ?></td>
                    <td class="fw-bold"><?= htmlspecialchars($s['p_name']) ?></td>
                    <td class="text-center"><span class="badge bg-dark px-3 py-2 font-monospace"><?= $s['score_value'] ?></span></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-warning text-white" 
                                onclick="openEditModal('<?= $s['p_id'] ?>', '<?= addslashes($s['p_name']) ?>', '<?= $s['score_value'] ?>')">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="score_entry.php?delete=<?= $s['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Remove score?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- EDIT SCORE MODAL -->
<div class="modal fade" id="editScoreModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">Edit Participant Score</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="participant_id" id="edit_p_id">
                <div class="mb-3">
                    <label class="form-label fw-bold">Participant</label>
                    <input type="text" id="edit_p_name" class="form-control bg-light" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">New Score</label>
                    <input type="number" step="0.1" name="score_value" id="edit_score" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="save_score" class="btn btn-warning text-white fw-bold">Update Score</button>
            </div>
        </form>
    </div>
</div>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openEditModal(p_id, p_name, score) {
        document.getElementById('edit_p_id').value = p_id;
        document.getElementById('edit_p_name').value = p_name;
        document.getElementById('edit_score').value = score;
        new bootstrap.Modal(document.getElementById('editScoreModal')).show();
    }

    // Live Search
    document.getElementById('scoreSearch').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelector("#scoreTable tbody").rows;
        for (let row of rows) {
            row.style.display = (row.innerText.toLowerCase().includes(filter)) ? "" : "none";
        }
    });
</script>
</body>
</html>