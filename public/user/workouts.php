<?php
require_once '../../config/db.php';
require_once '../../src/includes/auth_check.php';
require_once '../../src/includes/functions.php';
require_login();

$user_id = (int)$_SESSION['user_id'];
$page_title = "Workout Plans — VitalFit";

$plans_q = mysqli_query($conn, "SELECT * FROM workout_plans WHERE user_id=$user_id ORDER BY created_at DESC");
$all_exercises = [];
$ex_res = mysqli_query($conn, "SELECT id, name, category FROM exercises ORDER BY name ASC");
while ($r = mysqli_fetch_assoc($ex_res)) $all_exercises[] = $r;

include '../includes/user_header.php';
?>
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Workout Plans</h1>
        <p class="text-sm text-slate-500">Create custom schedules or generate an AI plan.</p>
    </div>
    <form action="/smart_fitness/src/user/workout_handler.php" method="POST">
        <input type="hidden" name="action" value="generate_ai_plan">
        <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl">+ Generate AI Plan</button>
    </form>
</div>
<?php show_flash(); ?>

<div class="bg-white p-5 rounded-2xl border border-slate-200 mb-6">
    <form action="/smart_fitness/src/user/workout_handler.php" method="POST" class="flex flex-wrap gap-3">
        <input type="hidden" name="action" value="create_plan">
        <input type="text" name="plan_name" required placeholder="New plan name (e.g. Summer Shred)" class="flex-1 min-w-[200px] px-4 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-5 py-2 rounded-xl">Create Plan</button>
    </form>
</div>

<div class="space-y-6">
    <?php if (mysqli_num_rows($plans_q) === 0): ?>
        <div class="bg-white p-8 rounded-2xl border border-slate-200 text-center text-slate-500 text-sm">No workout plans yet. Create one or click "Generate AI Plan"!</div>
    <?php endif; ?>
    <?php while ($plan = mysqli_fetch_assoc($plans_q)): $pid = (int)$plan['id']; ?>
        <div class="bg-white p-6 rounded-2xl border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5">
                    <h2 class="font-bold text-lg text-slate-900"><?= htmlspecialchars($plan['plan_name']) ?></h2>
                    <?php if ($plan['is_ai_generated']): ?>
                        <span class="text-xs font-bold bg-teal-100 text-teal-700 px-2.5 py-0.5 rounded-full">AI Generated</span>
                    <?php endif; ?>
                </div>
                <a href="/smart_fitness/src/user/workout_handler.php?action=delete_plan&id=<?= $pid ?>" onclick="return confirm('Delete this plan?')" class="text-xs font-semibold text-rose-600 hover:underline">Delete Plan</a>
            </div>

            <?php
            $items_q = mysqli_query($conn, "SELECT wpi.*, e.name, e.category FROM workout_plan_items wpi
                                            JOIN exercises e ON wpi.exercise_id = e.id
                                            WHERE wpi.plan_id=$pid ORDER BY FIELD(day_of_week,'Mon','Tue','Wed','Thu','Fri','Sat','Sun')");
            ?>
            <?php if (mysqli_num_rows($items_q) > 0): ?>
                <div class="overflow-x-auto mb-4">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-slate-400 uppercase border-b border-slate-100">
                            <tr><th class="py-2">Day</th><th class="py-2">Exercise</th><th class="py-2">Sets x Reps</th><th class="py-2">Duration</th><th></th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php while ($it = mysqli_fetch_assoc($items_q)): ?>
                                <tr>
                                    <td class="py-2.5 font-semibold text-emerald-700"><?= $it['day_of_week'] ?></td>
                                    <td class="py-2.5"><?= htmlspecialchars($it['name']) ?></td>
                                    <td class="py-2.5"><?= $it['sets'] ?> × <?= $it['reps'] ?></td>
                                    <td class="py-2.5"><?= $it['duration_min'] ?> min</td>
                                    <td class="py-2.5 text-right"><a href="/smart_fitness/src/user/workout_handler.php?action=delete_item&id=<?= $it['id'] ?>" class="text-xs text-rose-500 hover:underline">Remove</a></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <form action="/smart_fitness/src/user/workout_handler.php" method="POST" class="grid grid-cols-2 md:grid-cols-6 gap-2 pt-3 border-t border-slate-100">
                <input type="hidden" name="action" value="add_item">
                <input type="hidden" name="plan_id" value="<?= $pid ?>">
                <select name="exercise_id" class="col-span-2 px-3 py-2 rounded-lg border border-slate-300 text-xs">
                    <?php foreach ($all_exercises as $ex): ?>
                        <option value="<?= $ex['id'] ?>"><?= htmlspecialchars($ex['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="day_of_week" class="px-3 py-2 rounded-lg border border-slate-300 text-xs">
                    <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $d): ?><option><?= $d ?></option><?php endforeach; ?>
                </select>
                <input type="number" name="sets" value="3" min="1" placeholder="Sets" class="px-3 py-2 rounded-lg border border-slate-300 text-xs">
                <input type="number" name="reps" value="12" min="1" placeholder="Reps" class="px-3 py-2 rounded-lg border border-slate-300 text-xs">
                <button type="submit" class="bg-slate-900 hover:bg-emerald-600 text-white text-xs font-semibold rounded-lg py-2 transition">Add Exercise</button>
            </form>
        </div>
    <?php endwhile; ?>
</div>
<?php include '../includes/user_footer.php'; ?>
