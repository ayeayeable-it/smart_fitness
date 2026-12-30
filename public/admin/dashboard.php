<?php
require_once '../../config/db.php';
require_once '../../src/includes/auth_check.php';
require_once '../../src/includes/functions.php';
require_admin();

$page_title = "Admin Dashboard — VitalFit";
$users_cnt = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users"))['c'];
$ex_cnt = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM exercises"))['c'];
$tr_cnt = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM trainers"))['c'];
$cl_cnt = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM gym_classes"))['c'];
$bk_cnt = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM class_bookings WHERE booking_status='booked'"))['c'];

include '../includes/admin_header.php';
?>
<h1 class="text-2xl font-extrabold text-white mb-1">Admin Overview</h1>
<p class="text-sm text-slate-400 mb-6">Manage members, exercise library, trainers, and classes.</p>

<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl">
        <div class="text-xs text-slate-400 uppercase font-semibold">Users</div>
        <div class="text-3xl font-extrabold text-emerald-400 mt-1"><?= $users_cnt ?></div>
    </div>
    <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl">
        <div class="text-xs text-slate-400 uppercase font-semibold">Exercises</div>
        <div class="text-3xl font-extrabold text-teal-400 mt-1"><?= $ex_cnt ?></div>
    </div>
    <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl">
        <div class="text-xs text-slate-400 uppercase font-semibold">Trainers</div>
        <div class="text-3xl font-extrabold text-cyan-400 mt-1"><?= $tr_cnt ?></div>
    </div>
    <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl">
        <div class="text-xs text-slate-400 uppercase font-semibold">Classes</div>
        <div class="text-3xl font-extrabold text-orange-400 mt-1"><?= $cl_cnt ?></div>
    </div>
    <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl">
        <div class="text-xs text-slate-400 uppercase font-semibold">Bookings</div>
        <div class="text-3xl font-extrabold text-white mt-1"><?= $bk_cnt ?></div>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-6">
    <a href="exercises.php" class="bg-slate-900 border border-slate-800 hover:border-emerald-500/50 p-6 rounded-2xl transition">
        <div class="text-emerald-400 font-bold mb-1">Manage Exercise Library &rarr;</div>
        <p class="text-sm text-slate-400">Add or remove exercises used by the AI recommendation engine.</p>
    </a>
    <a href="classes.php" class="bg-slate-900 border border-slate-800 hover:border-emerald-500/50 p-6 rounded-2xl transition">
        <div class="text-emerald-400 font-bold mb-1">Schedule Gym Classes &rarr;</div>
        <p class="text-sm text-slate-400">Assign trainers, set capacities, and manage live class schedules.</p>
    </a>
</div>
<?php include '../includes/admin_footer.php'; ?>
