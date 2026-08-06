<?php
session_start();
include('../includes/db.php');

if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }

$comp_id = $_GET['id'];

// 1. Get competition details
$comp = $pdo->prepare("SELECT * FROM competitions WHERE id = ?");
$comp->execute([$comp_id]);
$c = $comp->fetch();

// 2. Get participants for THIS competition
$parts = $pdo->prepare("SELECT * FROM participants WHERE comp_id = ?");
$parts->execute([$comp_id]);
$participants = $parts->fetchAll();

// 3. Get scores for THIS competition
$scores = $pdo->prepare("SELECT p.name, s.score_value, s.remarks 
                         FROM scores s 
                         JOIN participants p ON s.participant_id = p.id 
                         WHERE p.comp_id = ? 
                         ORDER BY s.score_value DESC");
$scores->execute([$comp_id]);
$leaderboard = $scores->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Data - <?= $c['name'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-gray-100 flex">
    
    <!-- SIDEBAR -->
    <div class="w-64 h-screen bg-slate-900 text-white flex flex-col fixed shadow-xl">
        <div class="p-6 text-2xl font-bold border-b border-slate-700">CMS</div>
        <nav class="flex-1 p-4 space-y-4 mt-4">
            <a href="manage_competitions.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg text-white no-underline">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </nav>
    </div>

    <div class="ml-64 flex-1 p-8">
        <!-- TOP: THE COMPETITION INFO -->
        <div class="bg-white p-8 rounded-2xl shadow mb-8 border-t-4 border-blue-600">
            <h1 class="text-3xl font-black text-slate-800"><?= htmlspecialchars($c['name']) ?></h1>
            <p class="text-blue-600 font-bold italic"><?= $c['event_date'] ?></p>
            <p class="mt-4 text-slate-600"><?= htmlspecialchars($c['description']) ?></p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- LEFT: THE PARTICIPANTS -->
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="p-4 bg-slate-800 text-white font-bold uppercase text-xs tracking-widest">Participants Registered</div>
                <table class="w-full text-left">
                    <tbody class="divide-y">
                        <?php foreach($participants as $p): ?>
                        <tr><td class="p-4 text-slate-700"><?= htmlspecialchars($p['name']) ?></td><td class="p-4 text-slate-400 text-sm"><?= $p['email'] ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- RIGHT: THE SCORES -->
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="p-4 bg-blue-600 text-white font-bold uppercase text-xs tracking-widest">Competition Leaderboard</div>
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b"><tr><th class="p-4">Rank</th><th class="p-4">Name</th><th class="p-4 text-center">Score</th></tr></thead>
                    <tbody class="divide-y">
                        <?php $rank = 1; foreach($leaderboard as $l): ?>
                        <tr>
                            <td class="p-4 font-bold text-gray-400">#<?= $rank++ ?></td>
                            <td class="p-4 font-bold text-slate-800"><?= htmlspecialchars($l['name']) ?></td>
                            <td class="p-4 text-center font-mono font-bold text-blue-600"><?= $l['score_value'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</body>
</html>