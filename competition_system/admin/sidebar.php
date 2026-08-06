<!-- SIDEBAR -->
<div class="w-64 h-screen bg-slate-900 text-white flex flex-col fixed">
    <div class="p-6 text-2xl font-bold border-b border-slate-700 flex items-center gap-3">
        <i class="fas fa-trophy"></i> CMS
    </div>

    <nav class="flex-1 p-4 space-y-4 mt-4">
        <a href="dashboard.php" class="flex items-center gap-4 p-3 hover:bg-blue-600 rounded-lg transition">
            <i class="fas fa-chart-line text-lg"></i> <span>Dashboard</span>
        </a>
        <a href="manage_competitions.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition">
            <i class="fas fa-list-ul text-lg"></i> <span>Competitions</span>
        </a>
        <a href="manage_participants.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition">
            <i class="fas fa-users text-lg"></i> <span>Participants</span>
        </a>
        <a href="score_entry.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition">
            <i class="fas fa-pencil-alt text-lg"></i> <span>Scores</span>
        </a>
        <a href="leaderboard.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition">
            <i class="fas fa-medal text-lg"></i> <span>Leaderboard</span>
        </a>
        <!-- THIS IS WHERE THE CHARTS ARE -->
        <a href="analytics.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition">
            <i class="fas fa-chart-pie text-lg"></i> <span>Analytics</span>
        </a>
        <!-- NEW REPORTS LINK -->
        <a href="reports.php" class="flex items-center gap-4 p-3 hover:bg-slate-800 rounded-lg transition">
            <i class="fas fa-file-alt text-lg"></i> <span>Reports</span>
        </a>
    </nav>

    <div class="p-4 border-t border-slate-700">
        <a href="../logout.php" class="flex items-center gap-4 p-3 hover:bg-red-600 rounded-lg transition font-bold text-red-400 hover:text-white">
            <i class="fas fa-sign-out-alt text-lg"></i> <span>Logout</span>
        </a>
    </div>
</div>