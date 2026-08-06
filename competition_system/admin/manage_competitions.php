<?php 
session_start();
include('../includes/db.php'); 

// Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// 1. HANDLE ADD COMPETITION
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_competition'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $date = $_POST['event_date'];
    $desc = $_POST['description'];

    $stmt = $pdo->prepare("INSERT INTO competitions (name, category, event_date, description) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $category, $date, $desc]);
    $success = "Competition created successfully!";
}

// 2. HANDLE EDIT (UPDATE) COMPETITION
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_competition'])) {
    $id = $_POST['comp_id'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $date = $_POST['event_date'];
    $desc = $_POST['description'];

    $stmt = $pdo->prepare("UPDATE competitions SET name=?, category=?, event_date=?, description=? WHERE id=?");
    $stmt->execute([$name, $category, $date, $desc, $id]);
    $success = "Competition updated successfully!";
}

// 3. HANDLE DELETE
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM competitions WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_competitions.php");
}

// Fetch all competitions
$stmt = $pdo->query("SELECT * FROM competitions ORDER BY event_date DESC");
$competitions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Competitions - CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .main { margin-left: 250px; padding: 30px; width: calc(100% - 250px); }
        .card { border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .sidebar { z-index: 1000; }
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
        <a href="manage_competitions.php" class="flex items-center gap-4 p-3 bg-blue-600 rounded-lg transition text-white text-decoration-none font-bold">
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
        <a href="../logout.php" class="flex items-center gap-4 p-3 hover:bg-red-600 rounded-lg transition mt-10 text-red-400 text-decoration-none font-bold">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</div>

<!-- MAIN CONTENT -->
<div class="main">
    <h2 class="mb-4 fw-bold text-slate-800">Competitions Management</h2>

    <!-- ADD FORM CARD -->
    <div class="card p-4 mb-5 shadow-sm">
        <h5 class="fw-bold mb-3 text-primary">Create New Event</h5>
        <?php if(isset($success)) echo "<div class='alert alert-success alert-dismissible fade show'>$success<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>"; ?>
        
        <form method="POST" class="row g-3">
            <div class="col-md-6"><label class="form-label fw-bold">Name</label><input type="text" name="name" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label fw-bold">Category</label><select name="category" class="form-select"><option>Quiz</option><option>Coding</option><option>Debate</option><option>Sports</option></select></div>
            <div class="col-md-6"><label class="form-label fw-bold">Date</label><input type="date" name="event_date" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label fw-bold">Description</label><input type="text" name="description" class="form-control"></div>
            <div class="col-12"><button type="submit" name="add_competition" class="btn btn-primary px-4 fw-bold"><i class="fas fa-plus me-2"></i> Add Competition</button></div>
        </form>
    </div>

    <!-- TABLE CARD -->
    <div class="card p-0 shadow-sm overflow-hidden">
        <table class="table table-hover mb-0 align-middle" id="compTable">
            <thead class="table-primary">
                <tr><th class="ps-4">Name</th><th>Category</th><th>Date</th><th class="text-center">Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach($competitions as $c): ?>
                <tr>
                    <td class="ps-4 fw-bold"><?= htmlspecialchars($c['name']) ?></td>
                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($c['category']) ?></span></td>
                    <td><?= $c['event_date'] ?></td>
                    <td class="text-center">
                        <a href="view_competition.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                        <!-- EDIT BUTTON: Trigger Modal -->
                        <button type="button" class="btn btn-sm btn-warning text-white mx-1" 
                                onclick="openEditModal('<?= $c['id'] ?>', '<?= addslashes($c['name']) ?>', '<?= $c['category'] ?>', '<?= $c['event_date'] ?>', '<?= addslashes($c['description']) ?>')">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="manage_competitions.php?delete=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete event?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- EDIT MODAL (Pop-up) -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">Edit Competition</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <input type="hidden" name="comp_id" id="edit_id">
                <div class="col-12"><label class="form-label fw-bold">Competition Name</label><input type="text" name="name" id="edit_name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label fw-bold">Category</label><select name="category" id="edit_category" class="form-select"><option>Quiz</option><option>Coding</option><option>Debate</option><option>Sports</option></select></div>
                <div class="col-md-6"><label class="form-label fw-bold">Date</label><input type="date" name="event_date" id="edit_date" class="form-control" required></div>
                <div class="col-12"><label class="form-label fw-bold">Description</label><input type="text" name="description" id="edit_desc" class="form-control"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="update_competition" class="btn btn-warning text-white fw-bold">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // This function fills the Modal with data from the row you clicked
    function openEditModal(id, name, cat, date, desc) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_category').value = cat;
        document.getElementById('edit_date').value = date;
        document.getElementById('edit_desc').value = desc;
        
        var myModal = new bootstrap.Modal(document.getElementById('editModal'));
        myModal.show();
    }
</script>

</body>
</html>