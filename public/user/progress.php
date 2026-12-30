<?php
require_once '../../config/db.php';
require_once '../../src/includes/auth_check.php';
require_once '../../src/includes/functions.php';
require_login();

$user_id = (int)$_SESSION['user_id'];
$page_title = "Progress Tracker — VitalFit";

$logs_q = mysqli_query($conn, "SELECT * FROM progress_logs WHERE user_id=$user_id ORDER BY log_date DESC");

include '../includes/user_header.php';
?>
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-slate-900">Progress Tracking</h1>
    <p class="text-sm text-slate-500">Record daily workouts and monitor your body changes.</p>
</div>
<?php show_flash(); ?>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 h-fit">
        <h2 class="font-bold text-slate-900 mb-4">Log Activity</h2>
        <form action="/smart_fitness/src/user/progress_handler.php" method="POST" class="space-y-3.5">
            <input type="hidden" name="action" value="add">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Date</label>
                <input type="date" name="log_date" value="<?= date('Y-m-d') ?>" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Current Weight (kg)</label>
                <input type="number" step="0.1" name="weight_kg" placeholder="e.g. 68.5" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Minutes</label>
                    <input type="number" name="workout_minutes" value="30" min="0" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Calories</label>
                    <input type="number" step="1" name="calories_burned" value="250" min="0" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Notes</label>
                <input type="text" name="notes" placeholder="Felt energetic!" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
            </div>
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-xl text-sm transition">Save Log</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200">
        <h2 class="font-bold text-slate-900 mb-4">Activity History</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-400 uppercase border-b border-slate-100">
                    <tr><th class="py-2">Date</th><th class="py-2">Weight</th><th class="py-2">Duration</th><th class="py-2">Calories</th><th class="py-2">Notes</th><th></th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php while ($l = mysqli_fetch_assoc($logs_q)): ?>
                        <tr>
                            <td class="py-3 font-medium"><?= htmlspecialchars($l['log_date']) ?></td>
                            <td class="py-3"><?= $l['weight_kg'] ? $l['weight_kg'] . ' kg' : '—' ?></td>
                            <td class="py-3"><?= $l['workout_minutes'] ?> min</td>
                            <td class="py-3 text-orange-600 font-semibold"><?= $l['calories_burned'] ?> kcal</td>
                            <td class="py-3 text-slate-500 text-xs"><?= htmlspecialchars($l['notes']) ?></td>
                            <td class="py-3 text-right"><a href="/smart_fitness/src/user/progress_handler.php?action=delete&id=<?= $l['id'] ?>" class="text-xs text-rose-500 hover:underline">Delete</a></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../includes/user_footer.php'; ?>
