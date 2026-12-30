<?php
require_once '../../config/db.php';
require_once '../../src/includes/auth_check.php';
require_once '../../src/includes/functions.php';
require_admin();

$page_title = "Manage Exercises — VitalFit Admin";
$res = mysqli_query($conn, "SELECT * FROM exercises ORDER BY created_at DESC");

include '../includes/admin_header.php';
?>
<h1 class="text-2xl font-extrabold text-white mb-6">Exercise Library</h1>
<?php show_flash(); ?>

<form action="/smart_fitness/src/admin/exercise_handler.php" method="POST" class="bg-slate-900 border border-slate-800 p-5 rounded-2xl mb-6 grid md:grid-cols-3 gap-3">
    <input type="hidden" name="action" value="add">
    <input type="text" name="name" required placeholder="Exercise name" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
    <select name="category" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
        <?php foreach (['cardio','strength','flexibility','hiit','core'] as $c): ?><option value="<?= $c ?>"><?= ucfirst($c) ?></option><?php endforeach; ?>
    </select>
    <select name="difficulty" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
        <?php foreach (['beginner','intermediate','advanced'] as $d): ?><option value="<?= $d ?>"><?= ucfirst($d) ?></option><?php endforeach; ?>
    </select>
    <select name="target_goal" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
        <?php foreach (['weight_loss','muscle_gain','endurance','flexibility','general_fitness'] as $g): ?><option value="<?= $g ?>"><?= format_goal_label($g) ?></option><?php endforeach; ?>
    </select>
    <input type="number" step="0.1" name="calories_per_min" value="6.0" placeholder="kcal/min" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
    <input type="text" name="description" placeholder="Short description" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
    <button type="submit" class="md:col-span-3 bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-sm py-2.5 rounded-xl">Add Exercise</button>
</form>

<div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="text-xs text-slate-400 uppercase bg-slate-800/60">
            <tr><th class="px-5 py-3">Name</th><th class="px-5 py-3">Category</th><th class="px-5 py-3">Difficulty</th><th class="px-5 py-3">Goal</th><th class="px-5 py-3">kcal/min</th><th></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            <?php while ($e = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td class="px-5 py-3 font-semibold text-white"><?= htmlspecialchars($e['name']) ?></td>
                    <td class="px-5 py-3 text-emerald-400 capitalize"><?= $e['category'] ?></td>
                    <td class="px-5 py-3 capitalize"><?= $e['difficulty'] ?></td>
                    <td class="px-5 py-3 text-slate-300"><?= format_goal_label($e['target_goal']) ?></td>
                    <td class="px-5 py-3 text-orange-400"><?= $e['calories_per_min'] ?></td>
                    <td class="px-5 py-3 text-right"><a href="/smart_fitness/src/admin/exercise_handler.php?action=delete&id=<?= $e['id'] ?>" class="text-xs text-rose-400 hover:underline">Delete</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/admin_footer.php'; ?>
