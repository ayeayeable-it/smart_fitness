<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: /smart_fitness/public/admin/dashboard.php");
    } else {
        header("Location: /smart_fitness/public/user/dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VitalFit — Smart Fitness & Gym Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800">
    <header class="bg-white/90 backdrop-blur border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white font-extrabold">V</div>
                <span class="text-xl font-bold text-slate-900">Vital<span class="text-emerald-600">Fit</span></span>
            </div>
            <div class="flex items-center gap-3 text-sm font-semibold">
                <a href="auth/login.php" class="text-slate-600 hover:text-emerald-600 px-3 py-2">Sign In</a>
                <a href="auth/register.php" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl transition shadow-sm">Get Started</a>
            </div>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-6 py-16 md:py-24 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <span class="inline-block bg-emerald-100 text-emerald-700 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full mb-4">Smart Health & Fitness</span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 leading-tight mb-5">
                Train smarter with <span class="text-emerald-600">AI-guided</span> workouts & tracking.
            </h1>
            <p class="text-slate-600 text-lg mb-8">
                Calculate your BMI, set personal fitness goals, get tailored exercise recommendations, book live gym classes, and monitor your progress in one clean dashboard.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="auth/register.php" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-3 rounded-xl shadow-md transition">Start Free Account</a>
                <a href="auth/login.php" class="bg-white border border-slate-300 hover:border-emerald-400 text-slate-700 font-semibold px-6 py-3 rounded-xl transition">Member Login</a>
            </div>
        </div>
        <div class="bg-gradient-to-br from-emerald-600 via-teal-600 to-cyan-700 rounded-3xl p-8 text-white shadow-xl">
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white/15 backdrop-blur rounded-2xl p-5">
                    <div class="text-emerald-100 text-xs font-semibold mb-1">BMI Status</div>
                    <div class="text-2xl font-extrabold">23.1</div>
                    <div class="text-xs text-emerald-200 mt-1">Healthy Range</div>
                </div>
                <div class="bg-white/15 backdrop-blur rounded-2xl p-5">
                    <div class="text-emerald-100 text-xs font-semibold mb-1">Weekly Goal</div>
                    <div class="text-2xl font-extrabold">4 / 5</div>
                    <div class="text-xs text-emerald-200 mt-1">Workouts Done</div>
                </div>
                <div class="bg-white/15 backdrop-blur rounded-2xl p-5 col-span-2">
                    <div class="text-emerald-100 text-xs font-semibold mb-2">AI Exercise Match</div>
                    <div class="flex items-center justify-between text-sm">
                        <span>HIIT & Strength Circuit</span>
                        <span class="bg-orange-400 text-slate-950 font-bold text-xs px-2.5 py-0.5 rounded-full">Recommended</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-6 pb-20 grid md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center mb-4">01</div>
            <h3 class="font-bold text-lg mb-2">BMI & AI Coach</h3>
            <p class="text-sm text-slate-600">Instant BMI categorization paired with rule-based exercise recommendations matched to your goals.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-200">
            <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-700 font-bold flex items-center justify-center mb-4">02</div>
            <h3 class="font-bold text-lg mb-2">Workout & Class Booking</h3>
            <p class="text-sm text-slate-600">Build custom weekly plans or auto-generate an AI schedule, and book trainer-led gym classes.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-200">
            <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-700 font-bold flex items-center justify-center mb-4">03</div>
            <h3 class="font-bold text-lg mb-2">Progress Analytics</h3>
            <p class="text-sm text-slate-600">Log your daily workouts, weight changes, and calories burned to stay motivated over time.</p>
        </div>
    </section>
</body>
</html>
