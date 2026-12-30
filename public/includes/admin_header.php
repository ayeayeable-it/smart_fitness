<?php
$current_page = basename($_SERVER['PHP_SELF']);
function a_nav_cls($page, $current) {
    return $page === $current
        ? 'bg-emerald-500 text-slate-950 font-semibold'
        : 'text-slate-300 hover:bg-slate-800 hover:text-emerald-400';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Admin — VitalFit' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex">
    <aside class="w-64 bg-slate-900 border-r border-slate-800 flex flex-col justify-between fixed h-full">
        <div class="p-5">
            <div class="flex items-center gap-2.5 mb-8">
                <div class="w-9 h-9 rounded-xl bg-emerald-500 flex items-center justify-center text-slate-950 font-extrabold">V</div>
                <div>
                    <div class="font-bold text-white leading-tight">Vital<span class="text-emerald-400">Fit</span></div>
                    <div class="text-[11px] text-slate-400 font-medium">Admin Console</div>
                </div>
            </div>
            <nav class="space-y-1.5 text-sm">
                <a href="dashboard.php" class="block px-3.5 py-2.5 rounded-xl transition <?= a_nav_cls('dashboard.php', $current_page) ?>">Dashboard</a>
                <a href="users.php" class="block px-3.5 py-2.5 rounded-xl transition <?= a_nav_cls('users.php', $current_page) ?>">Users</a>
                <a href="exercises.php" class="block px-3.5 py-2.5 rounded-xl transition <?= a_nav_cls('exercises.php', $current_page) ?>">Exercises</a>
                <a href="trainers.php" class="block px-3.5 py-2.5 rounded-xl transition <?= a_nav_cls('trainers.php', $current_page) ?>">Trainers</a>
                <a href="classes.php" class="block px-3.5 py-2.5 rounded-xl transition <?= a_nav_cls('classes.php', $current_page) ?>">Gym Classes</a>
                <a href="bookings.php" class="block px-3.5 py-2.5 rounded-xl transition <?= a_nav_cls('bookings.php', $current_page) ?>">Bookings</a>
            
            </nav>
        </div>
        <div class="p-5 border-t border-slate-800">
            <div class="text-xs text-slate-400 mb-1">Admin</div>
            <div class="text-sm font-semibold text-white mb-3"><?= htmlspecialchars($_SESSION['full_name'] ?? 'Admin') ?></div>
            <a href="/smart_fitness/src/auth/logout.php" class="block text-center text-xs font-semibold text-rose-400 bg-rose-500/10 hover:bg-rose-500/20 py-2 rounded-lg transition">Log Out</a>
        </div>
    </aside>
    <main class="flex-1 ml-64 p-8 max-w-6xl w-full">
