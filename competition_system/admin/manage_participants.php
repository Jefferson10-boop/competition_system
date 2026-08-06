<?php 
session_start();
include('../includes/db.php'); 

// Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// --- LOGIC: HANDLE EDIT DATA FETCHING ---
$edit_mode = false;
$edit_data = [
    'id' => '',
    'name' => '',
    'email' => '',
    'phone' => '',
    'comp_id' => ''
];

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM participants WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $res = $stmt->fetch();
    if ($res) {
        $edit_mode = true;
        $edit_data = $res;
    }
}

// --- LOGIC: CREATE OR UPDATE PARTICIPANT ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['register_participant'])) {
        // ADD NEW
        $comp_id = $_POST['comp_id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];

        $stmt = $pdo->prepare("INSERT INTO participants (comp_id, name, email, phone) VALUES (?, ?, ?, ?)");
        $stmt->execute([$comp_id, $name, $email, $phone]);
        $success = "Participant registered successfully!";
    } elseif (isset($_POST['update_participant'])) {
        // UPDATE EXISTING
        $id = $_POST['participant_id'];
        $comp_id = $_POST['comp_id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];

        $stmt = $pdo->prepare("UPDATE participants SET comp_id = ?, name = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->execute([$comp_id, $name, $email, $phone, $id]);
        header("Location: manage_participants.php?msg=updated");
        exit();
    }
}

// Handle Delete Logic
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM participants WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_participants.php");
    exit();
}

// Fetch helper data
$comp_stmt = $pdo->query("SELECT id, name FROM competitions ORDER BY name ASC");
$competitions = $comp_stmt->fetchAll();

$stmt = $pdo->query("SELECT p.*, c.name as comp_name 
                    FROM participants p 
                    JOIN competitions c ON p.comp_id = c.id 
                    ORDER BY p.id DESC");
$participants = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participants Management - CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .main { margin-left: 250px; padding: 30px; width: calc(100% - 250px); }
        .card { border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .table thead { background: #0d6efd; color: white; }
    </style>
</head>
<body class="bg-light flex">

<!-- SIDEBAR -->
<div class="w-64 h-screen bg-slate-900 text-white flex flex-col fixed shadow-xl">
    <div class="p-6 text-2xl font-bold border-b border-slate-700 flex items-center gap-3">
        <i class="fas fa-trophy text-blue-400"></i> CMS
    </div>
    <nav class="flex-1 p-4 space-y-4 mt-4">
        <a href="dashboard.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="manage_competitions.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none"><i class="fas fa-list-ul"></i> Competitions</a>
        <a href="manage_participants.php" class="flex items-center gap-4 p-3 bg-blue-600 rounded-lg transition text-white text-decoration-none font-bold"><i class="fas fa-users"></i> Participants</a>
        <a href="score_entry.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none"><i class="fas fa-pencil-alt"></i> Scores</a>
        <a href="leaderboard.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition text-white text-decoration-none"><i class="fas fa-medal"></i> Leaderboard</a>
        <a href="../logout.php" class="flex items-center gap-4 p-3 hover:bg-red-600 rounded-lg transition mt-10 text-red-400 text-decoration-none font-bold"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</div>

<div class="main">
    <h2 class="mb-4 fw-bold text-slate-800">Participants Management</h2>

    <!-- DYNAMIC FORM CARD (Add or Edit) -->
    <div class="card p-4 mb-5 shadow-sm border-top border-4 <?= $edit_mode ? 'border-warning' : 'border-primary' ?>">
        <h5 class="fw-bold mb-3 <?= $edit_mode ? 'text-warning' : 'text-primary' ?>">
            <?= $edit_mode ? '<i class="fas fa-edit"></i> Edit Participant' : '<i class="fas fa-user-plus"></i> Add New Participant' ?>
        </h5>
        
        <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'updated') echo "<div class='alert alert-info'>Participant details updated.</div>"; ?>
        
        <form method="POST" class="row g-3">
            <input type="hidden" name="participant_id" value="<?= $edit_data['id'] ?>">

            <div class="col-md-6">
                <label class="form-label fw-bold">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($edit_data['name']) ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($edit_data['email']) ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($edit_data['phone']) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Select Competition</label>
                <select name="comp_id" class="form-select" required>
                    <option value="">-- Choose Event --</option>
                    <?php foreach($competitions as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($edit_data['comp_id'] == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12">
                <?php if($edit_mode): ?>
                    <button type="submit" name="update_participant" class="btn btn-warning px-4 fw-bold">Update Participant</button>
                    <a href="manage_participants.php" class="btn btn-secondary px-4">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="register_participant" class="btn btn-primary px-4 fw-bold">Register Participant</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- SEARCH -->
    <div class="mb-3">
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
            <input type="text" id="partSearch" class="form-control border-start-0" placeholder="Search participant...">
        </div>
    </div>

    <!-- TABLE -->
    <div class="card p-0 shadow-sm overflow-hidden">
        <table class="table table-hover mb-0 align-middle" id="participantTable">
            <thead>
                <tr>
                    <th class="ps-4">Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Competition</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($participants as $p): ?>
                <tr>
                    <td class="ps-4 fw-bold text-slate-700"><?= htmlspecialchars($p['name']) ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($p['email']) ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($p['phone']) ?></td>
                    <td><span class="badge bg-primary px-3 rounded-pill uppercase text-[10px] tracking-wider"><?= htmlspecialchars($p['comp_name']) ?></span></td>
                    <td class="text-center">
                        <div class="btn-group">
                            <!-- EDIT BUTTON -->
                            <a href="manage_participants.php?edit=<?= $p['id'] ?>" class="btn btn-sm btn-outline-warning rounded-circle me-2">
                                <i class="fas fa-edit"></i>
                            </a>
                            <!-- DELETE BUTTON -->
                            <a href="manage_participants.php?delete=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Delete this participant?')">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('partSearch').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelector("#participantTable tbody").rows;
        for (let i = 0; i < rows.length; i++) {
            let name = rows[i].cells[0].textContent.toLowerCase();
            let comp = rows[i].cells[3].textContent.toLowerCase();
            rows[i].style.display = (name.includes(filter) || comp.includes(filter)) ? "" : "none";
        }
    });
</script>

</body>
</html>