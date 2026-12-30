<?php
session_start();
require_once '../../src/includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — VitalFit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-teal-50 to-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-lg border border-slate-200 p-8">
        <div class="text-center mb-6">
            <a href="../index.php" class="inline-flex items-center gap-2 mb-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white font-extrabold flex items-center justify-center">V</div>
                <span class="text-xl font-bold text-slate-900">Vital<span class="text-emerald-600">Fit</span></span>
            </a>
            <h1 class="text-2xl font-bold text-slate-900">Welcome back</h1>
            <p class="text-sm text-slate-500 mt-1">Sign in to continue your fitness journey</p>
        </div>
        <?php show_flash(); ?>
        <form action="/smart_fitness/src/auth/login_handler.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
                <input type="email" name="email" required placeholder="you@example.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-xl transition shadow-sm">Sign In</button>
        </form>
        <p class="text-center text-sm text-slate-600 mt-6">
            New here? <a href="register.php" class="text-emerald-600 font-semibold hover:underline">Create an account</a>
        </p>
        <div class="mt-5 p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-500">
            <strong>Demo Accounts:</strong><br>
            Admin: admin@smartfitness.com / password<br>
            User: user@smartfitness.com / password
        </div>
    </div>
</body>
</html>
