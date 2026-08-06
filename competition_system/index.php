<?php 
include('includes/db.php'); 

// 1. Fetch ALL competitions for the Slider and the Dropdown
$all_comps = $pdo->query("SELECT * FROM competitions ORDER BY event_date DESC")->fetchAll();

// 2. Get the selected competition ID from the URL (default to the latest one)
$selected_id = isset($_GET['id']) ? $_GET['id'] : (count($all_comps) > 0 ? $all_comps[0]['id'] : null);

// 3. Fetch data ONLY for the selected competition
$comp_info = null;
$participants = [];
$scores = [];

if ($selected_id) {
    $stmt = $pdo->prepare("SELECT * FROM competitions WHERE id = ?");
    $stmt->execute([$selected_id]);
    $comp_info = $stmt->fetch();

    $stmt = $pdo->prepare("SELECT * FROM participants WHERE comp_id = ?");
    $stmt->execute([$selected_id]);
    $participants = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT p.name, s.score_value FROM scores s JOIN participants p ON s.participant_id = p.id WHERE p.comp_id = ? ORDER BY s.score_value DESC");
    $stmt->execute([$selected_id]);
    $scores = $stmt->fetchAll();
}

// Stats for the selected competition
$total_p = count($participants);
$avg_score = count($scores) > 0 ? array_sum(array_column($scores, 'score_value')) / count($scores) : 0;
$top_score = count($scores) > 0 ? $scores[0]['score_value'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Competition Portal | CompeteTrack</title>
    
    <!-- Scripts & Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <style>
        .swiper-pagination-bullet-active { background: #2563eb !important; }
        details summary::-webkit-details-marker { display: none; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 font-sans">

    <!-- NAVIGATION -->
    <nav class="bg-white border-b sticky top-0 z-[100] p-4 shadow-sm">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center gap-2">
                <i class="fas fa-trophy text-blue-600 text-2xl"></i>
                <span class="text-xl font-black text-slate-800 uppercase italic">CompeteTrack</span>
            </div>
            <div class="hidden md:flex gap-8 text-xs font-bold text-slate-500 uppercase tracking-widest">
                <a href="#portal" class="hover:text-blue-600 transition">Event Portal</a>
                <a href="#instructions" class="hover:text-blue-600 transition">How it Works</a>
                <a href="#faq" class="hover:text-blue-600 transition">FAQ</a>
            </div>
            <a href="login.php" class="bg-slate-800 text-white px-5 py-2 rounded-full font-bold text-xs uppercase hover:bg-blue-600 transition shadow-lg">Admin Login</a>
        </div>
    </nav>

    <!-- 1. HERO SLIDER SECTION -->
    <div class="swiper mySwiper h-[400px] md:h-[500px]">
        <div class="swiper-wrapper">
            <div class="swiper-slide relative flex items-center justify-center bg-slate-900 text-white">
                <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=2071&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover opacity-40">
                <div class="relative z-10 text-center px-6">
                    <h1 class="text-4xl md:text-6xl font-black mb-4 uppercase italic">Championship Live</h1>
                    <p class="text-lg md:text-xl max-w-2xl mx-auto opacity-90">Real-time rankings and individualized competition analytics.</p>
                </div>
            </div>
            <div class="swiper-slide relative flex items-center justify-center bg-blue-900 text-white">
                <img src="https://images.unsplash.com/photo-1551818255-e6e10975bc17?q=80&w=2073&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover opacity-30">
                <div class="relative z-10 text-center px-6">
                    <h1 class="text-4xl md:text-6xl font-black mb-4 uppercase">Top Performance</h1>
                    <p class="text-lg md:text-xl mb-6 tracking-widest">Leading Score: <span class="text-yellow-400 font-bold"><?= number_format($top_score, 1) ?></span></p>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>

    <!-- MAIN PORTAL WRAPPER -->
    <div id="portal" class="container mx-auto mt-[-50px] relative z-20 px-4">
        
        <!-- COMPETITION SELECTOR -->
        <div class="bg-white p-8 rounded-3xl shadow-xl border border-slate-200 mb-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <h2 class="text-2xl font-black text-slate-800 uppercase">Select Event</h2>
                <p class="text-slate-400 text-sm">Switch between competitions to view specific results.</p>
            </div>
            <form method="GET" class="w-full md:w-1/3">
                <select name="id" onchange="this.form.submit()" class="w-full p-4 bg-slate-100 border-none rounded-2xl font-bold text-blue-600 focus:ring-2 focus:ring-blue-500">
                    <?php foreach($all_comps as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $selected_id == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <?php if($comp_info): ?>
        
            <!-- STATS STRIP -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-blue-600 text-white p-8 rounded-3xl shadow-lg flex items-center justify-between">
                    <div><p class="text-[10px] uppercase font-bold opacity-70 tracking-widest">Participants</p><h3 class="text-4xl font-black"><?= $total_p ?></h3></div>
                    <i class="fas fa-users text-3xl opacity-30"></i>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 flex items-center justify-between">
                    <div><p class="text-slate-400 text-[10px] uppercase font-bold tracking-widest">Avg Score</p><h3 class="text-4xl font-black text-slate-800"><?= number_format($avg_score, 1) ?>%</h3></div>
                    <i class="fas fa-chart-line text-3xl text-blue-100"></i>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 flex items-center justify-between">
                    <div><p class="text-slate-400 text-[10px] uppercase font-bold tracking-widest">Top Mark</p><h3 class="text-4xl font-black text-green-500"><?= number_format($top_score, 1) ?></h3></div>
                    <i class="fas fa-medal text-3xl text-yellow-100"></i>
                </div>
            </div>

            <!-- TABS AREA -->
            <div x-data="{ tab: 'leaderboard' }" x-cloak class="mb-20">
                <div class="flex flex-wrap gap-2 mb-8 border-b border-slate-200 pb-4">
                    <button @click="tab = 'leaderboard'" :class="tab === 'leaderboard' ? 'bg-blue-600 text-white shadow-lg' : 'bg-white text-slate-500'" class="px-8 py-3 rounded-full font-bold text-xs uppercase tracking-widest transition">Leaderboard</button>
                    <button @click="tab = 'info'" :class="tab === 'info' ? 'bg-blue-600 text-white shadow-lg' : 'bg-white text-slate-500'" class="px-8 py-3 rounded-full font-bold text-xs uppercase tracking-widest transition">Event Info</button>
                    <button @click="tab = 'participants'" :class="tab === 'participants' ? 'bg-blue-600 text-white shadow-lg' : 'bg-white text-slate-500'" class="px-8 py-3 rounded-full font-bold text-xs uppercase tracking-widest transition">Attendee List</button>
                    <button @click="tab = 'charts'" :class="tab === 'charts' ? 'bg-blue-600 text-white shadow-lg' : 'bg-white text-slate-500'" class="px-8 py-3 rounded-full font-bold text-xs uppercase tracking-widest transition">Data Visualization</button>
                </div>

                <!-- TAB: LEADERBOARD -->
                <div x-show="tab === 'leaderboard'" class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-slate-900 text-white uppercase text-[10px] tracking-widest">
                            <tr><th class="p-6">Rank</th><th class="p-6">Name</th><th class="p-6 text-center">Score</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php $rank=1; foreach($scores as $s): ?>
                            <tr class="<?= $rank <= 3 ? 'bg-blue-50/30' : '' ?> hover:bg-slate-50 transition">
                                <td class="p-6 font-black text-slate-300">#<?= $rank ?></td>
                                <td class="p-6 font-bold text-slate-800 uppercase"><?= htmlspecialchars($s['name']) ?></td>
                                <td class="p-6 text-center"><span class="bg-blue-600 text-white px-5 py-1 rounded-full font-mono font-bold"><?= number_format($s['score_value'], 1) ?></span></td>
                            </tr>
                            <?php $rank++; endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- TAB: INFO -->
                <div x-show="tab === 'info'" class="bg-white p-10 rounded-3xl border border-slate-200 shadow-sm">
                    <h2 class="text-3xl font-black text-slate-800 mb-4"><?= htmlspecialchars($comp_info['name']) ?></h2>
                    <div class="flex items-center gap-4 mb-8">
                        <span class="bg-blue-100 text-blue-700 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest"><?= $comp_info['category'] ?></span>
                        <span class="text-slate-400 font-bold text-sm"><i class="fas fa-calendar-day me-2"></i><?= $comp_info['event_date'] ?></span>
                    </div>
                    <p class="text-slate-600 leading-relaxed text-xl"><?= nl2br(htmlspecialchars($comp_info['description'])) ?></p>
                </div>

                <!-- TAB: PARTICIPANTS -->
                <div x-show="tab === 'participants'" class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 border-b"><tr><th class="p-6 text-[10px] uppercase font-black text-slate-400 tracking-widest">Full Registered Name</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach($participants as $p): ?>
                                <tr><td class="p-6 font-bold text-slate-700 uppercase"><?= htmlspecialchars($p['name']) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- TAB: CHARTS -->
                <div x-show="tab === 'charts'" class="bg-white p-10 rounded-3xl border border-slate-200 shadow-sm">
                    <h3 class="font-black text-slate-400 uppercase text-xs tracking-widest mb-10 text-center">Score distribution</h3>
                    <div class="max-w-3xl mx-auto"><canvas id="compChart"></canvas></div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- 2. INSTRUCTIONS SECTION -->
    <section id="instructions" class="bg-slate-900 py-24 text-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-20">
                <h2 class="text-3xl font-black uppercase tracking-tighter italic">Evaluation Process</h2>
                <div class="w-20 h-1 bg-blue-500 mx-auto mt-4"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-16">
                <div class="text-center">
                    <div class="w-20 h-20 bg-slate-800 rounded-3xl flex items-center justify-center mx-auto mb-8 border border-slate-700">
                        <i class="fas fa-gavel text-2xl text-blue-400"></i>
                    </div>
                    <h4 class="text-xl font-bold mb-4 uppercase">1. Judging</h4>
                    <p class="text-slate-400">Panel experts evaluate performance based on technical accuracy and presentation.</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-slate-800 rounded-3xl flex items-center justify-center mx-auto mb-8 border border-slate-700">
                        <i class="fas fa-server text-2xl text-blue-400"></i>
                    </div>
                    <h4 class="text-xl font-bold mb-4 uppercase">2. Processing</h4>
                    <p class="text-slate-400">Scores are digitized and aggregated through our secure CMS protocols.</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-slate-800 rounded-3xl flex items-center justify-center mx-auto mb-8 border border-slate-700">
                        <i class="fas fa-satellite-dish text-2xl text-blue-400"></i>
                    </div>
                    <h4 class="text-xl font-bold mb-4 uppercase">3. Broadcast</h4>
                    <p class="text-slate-400">The leaderboard updates instantly for public view across all individualized portals.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. FAQ SECTION -->
    <section id="faq" class="container mx-auto py-24 px-6">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-3xl font-black text-center mb-16 uppercase italic">Frequently Asked Questions</h2>
            <div class="space-y-4">
                <details class="group bg-white border border-slate-200 rounded-2xl overflow-hidden" open>
                    <summary class="flex justify-between items-center p-6 cursor-pointer font-bold text-slate-800 hover:bg-slate-50 transition">
                        How are scores calculated?
                        <i class="fas fa-chevron-down text-slate-400 group-open:rotate-180 transition"></i>
                    </summary>
                    <div class="px-6 pb-6 text-slate-500 leading-relaxed">Scores are weighted based on specific criteria defined within each competition's ruleset.</div>
                </details>
                <details class="group bg-white border border-slate-200 rounded-2xl overflow-hidden">
                    <summary class="flex justify-between items-center p-6 cursor-pointer font-bold text-slate-800 hover:bg-slate-50 transition">
                        When will results be final?
                        <i class="fas fa-chevron-down text-slate-400 group-open:rotate-180 transition"></i>
                    </summary>
                    <div class="px-6 pb-6 text-slate-500 leading-relaxed">The live leaderboard is preliminary. Official results are locked after the manual verification phase.</div>
                </details>
            </div>
        </div>
    </section>

    <footer class="bg-slate-100 py-12 border-t border-slate-200 text-center">
        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">&copy; <?= date('Y'); ?> CompeteTrack Analytics. All rights reserved.</p>
    </footer>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Hero Slider
        new Swiper(".mySwiper", {
            loop: true,
            autoplay: { delay: 5000 },
            pagination: { el: ".swiper-pagination", clickable: true },
        });

        // Dynamic Chart
        const ctx = document.getElementById('compChart');
        if(ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?= json_encode(array_column($scores, 'name')) ?>,
                    datasets: [{
                        label: 'Points Scored',
                        data: <?= json_encode(array_column($scores, 'score_value')) ?>,
                        backgroundColor: '#2563eb',
                        borderRadius: 12
                    }]
                },
                options: { 
                    responsive: true, 
                    scales: { y: { beginAtZero: true, max: 100, grid: { display: false } }, x: { grid: { display: false } } },
                    plugins: { legend: { display: false } }
                }
            });
        }
    </script>
</body>
</html>