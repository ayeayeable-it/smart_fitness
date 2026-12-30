<?php
require_once '../../config/db.php';
require_once '../../src/includes/auth_check.php';
require_once '../../src/includes/functions.php';
require_login();

$user_id = (int)$_SESSION['user_id'];
$page_title = "Dashboard — VitalFit";

$bmi_q = mysqli_query($conn, "SELECT * FROM bmi_records WHERE user_id=$user_id ORDER BY recorded_at DESC LIMIT 1");
$latest_bmi = mysqli_fetch_assoc($bmi_q);

$goal_q = mysqli_query($conn, "SELECT * FROM fitness_goals WHERE user_id=$user_id AND status='active' ORDER BY created_at DESC LIMIT 1");
$active_goal = mysqli_fetch_assoc($goal_q);

$plans_cnt = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM workout_plans WHERE user_id=$user_id"))['c'];
$booked_q = mysqli_query($conn, "SELECT gc.title, gc.schedule_datetime, t.name AS trainer_name
                                 FROM class_bookings cb
                                 JOIN gym_classes gc ON cb.class_id = gc.id
                                 JOIN trainers t ON gc.trainer_id = t.id
                                 WHERE cb.user_id=$user_id AND cb.booking_status='booked'
                                 ORDER BY gc.schedule_datetime ASC LIMIT 4");

$logs_q = mysqli_query($conn, "SELECT * FROM progress_logs WHERE user_id=$user_id ORDER BY log_date DESC LIMIT 5");

include '../includes/user_header.php';
?>
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-slate-900">Hello, <?= htmlspecialchars($_SESSION['full_name']) ?>!</h1>
    <p class="text-sm text-slate-500">Here is your daily health & exercise snapshot.</p>
</div>
<?php show_flash(); ?>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <div class="text-xs font-semibold text-slate-400 uppercase mb-1">Latest BMI</div>
        <div class="text-3xl font-extrabold text-emerald-600"><?= $latest_bmi ? $latest_bmi['bmi_value'] : '—' ?></div>
        <div class="text-xs font-medium text-slate-500 mt-1"><?= $latest_bmi ? $latest_bmi['category'] : 'Calculate in BMI & AI' ?></div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <div class="text-xs font-semibold text-slate-400 uppercase mb-1">Active Goal</div>
        <div class="text-lg font-bold text-slate-900 mt-1"><?= $active_goal ? format_goal_label($active_goal['goal_type']) : 'Not Set' ?></div>
        <div class="text-xs text-teal-600 font-medium mt-1"><?= $active_goal && $active_goal['target_weight_kg'] ? "Target: {$active_goal['target_weight_kg']} kg" : 'Set in Profile' ?></div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <div class="text-xs font-semibold text-slate-400 uppercase mb-1">Workout Plans</div>
        <div class="text-3xl font-extrabold text-teal-600"><?= $plans_cnt ?></div>
        <a href="workouts.php" class="text-xs text-emerald-600 font-semibold hover:underline mt-1 inline-block">Manage plans &rarr;</a>
    </div>
    <div class="bg-gradient-to-br from-emerald-600 to-teal-600 p-5 rounded-2xl text-white">
        <div class="text-xs font-semibold text-emerald-100 uppercase mb-1">Quick Action</div>
        <div class="text-sm font-bold mb-3">Get fresh AI exercise picks</div>
        <a href="bmi_ai.php" class="inline-block bg-white text-emerald-700 text-xs font-bold px-3 py-1.5 rounded-lg hover:bg-emerald-50">Open AI Coach</a>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-slate-900">Upcoming Booked Classes</h2>
            <a href="classes.php" class="text-xs font-semibold text-emerald-600 hover:underline">Browse all</a>
        </div>
        <?php if (mysqli_num_rows($booked_q) > 0): ?>
            <div class="space-y-3">
                <?php while ($c = mysqli_fetch_assoc($booked_q)): ?>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                        <div>
                            <div class="font-semibold text-sm text-slate-800"><?= htmlspecialchars($c['title']) ?></div>
                            <div class="text-xs text-slate-500"><?= htmlspecialchars($c['trainer_name']) ?></div>
                        </div>
                        <span class="text-xs font-semibold bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full">
                            <?= date('M d, H:i', strtotime($c['schedule_datetime'])) ?>
                        </span>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="text-sm text-slate-500">No upcoming gym classes booked yet.</p>
        <?php endif; ?>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-slate-900">Recent Progress Logs</h2>
            <a href="progress.php" class="text-xs font-semibold text-emerald-600 hover:underline">Log activity</a>
        </div>
        <?php if (mysqli_num_rows($logs_q) > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-slate-400 uppercase border-b border-slate-100">
                        <tr><th class="py-2">Date</th><th class="py-2">Weight</th><th class="py-2">Minutes</th><th class="py-2">Calories</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php while ($l = mysqli_fetch_assoc($logs_q)): ?>
                            <tr>
                                <td class="py-2.5 font-medium"><?= htmlspecialchars($l['log_date']) ?></td>
                                <td class="py-2.5"><?= $l['weight_kg'] ? $l['weight_kg'] . ' kg' : '—' ?></td>
                                <td class="py-2.5"><?= $l['workout_minutes'] ?> min</td>
                                <td class="py-2.5 text-orange-600 font-semibold"><?= $l['calories_burned'] ?> kcal</td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-sm text-slate-500">No workouts logged yet. Start today!</p>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/user_footer.php'; ?>
