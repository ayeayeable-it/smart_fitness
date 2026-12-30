<?php
$current_page = basename($_SERVER['PHP_SELF']);
function nav_cls($page, $current) {
    return $page === $current
        ? 'bg-emerald-600 text-white shadow-sm'
        : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-700';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'VitalFit — Smart Fitness & Gym' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-slate-200 hidden md:flex flex-col justify-between fixed h-full">
        <div class="p-5">
            <a href="dashboard.php" class="flex items-center gap-2.5 mb-8">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white font-extrabold shadow-sm">V</div>
                <div>
                    <div class="font-bold text-slate-900 leading-tight">Vital<span class="text-emerald-600">Fit</span></div>
                    <div class="text-[11px] text-slate-400 font-medium">Health & Exercise</div>
                </div>
            </a>
            <nav class="space-y-1.5 text-sm font-medium">
                <a href="dashboard.php" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition <?= nav_cls('dashboard.php', $current_page) ?>">
                    <span>Dashboard</span>
                </a>
                <a href="bmi_ai.php" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition <?= nav_cls('bmi_ai.php', $current_page) ?>">
                    <span>BMI & AI Coach</span>
                </a>
                <a href="workouts.php" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition <?= nav_cls('workouts.php', $current_page) ?>">
                    <span>Workout Plans</span>
                </a>
                <a href="classes.php" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition <?= nav_cls('classes.php', $current_page) ?>">
                    <span>Gym Classes</span>
                </a>
                <a href="progress.php" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition <?= nav_cls('progress.php', $current_page) ?>">
                    <span>Progress Tracker</span>
                </a>
                <a href="profile.php" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition <?= nav_cls('profile.php', $current_page) ?>">
                    <span>Profile & Goals</span>
                </a>
            </nav>
        </div>
        <div class="p-5 border-t border-slate-100">
            <div class="text-xs text-slate-400 mb-1">Signed in as</div>
            <div class="text-sm font-semibold text-slate-800 truncate mb-3"><?= htmlspecialchars($_SESSION['full_name'] ?? 'Member') ?></div>
            <a href="/smart_fitness/src/auth/logout.php" class="block text-center text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 py-2 rounded-lg transition">Log Out</a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 md:ml-64 p-5 md:p-8 max-w-6xl w-full">
        <!-- Mobile Header -->
        <div class="md:hidden flex items-center justify-between mb-5 bg-white p-3 rounded-xl border border-slate-200">
            <span class="font-bold text-emerald-700">VitalFit</span>
            <div class="flex gap-3 text-xs font-semibold">
                <a href="dashboard.php">Home</a>
                <a href="bmi_ai.php">BMI</a>
                <a href="workouts.php">Plans</a>
                <a href="classes.php">Classes</a>
                <a href="/smart_fitness/src/auth/logout.php" class="text-rose-600">Logout</a>
            </div>
        </div>
