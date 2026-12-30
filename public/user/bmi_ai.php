<?php
require_once '../../config/db.php';
require_once '../../config/ai_config.php';
require_once '../../src/includes/auth_check.php';
require_once '../../src/includes/functions.php';
require_login();

$user_id = (int)$_SESSION['user_id'];
$page_title = "BMI & AI Coach — VitalFit";

$u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT height_cm, weight_kg FROM users WHERE id=$user_id"));
$bmi_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bmi_records WHERE user_id=$user_id ORDER BY recorded_at DESC LIMIT 1"));
$goal_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM fitness_goals WHERE user_id=$user_id AND status='active' ORDER BY created_at DESC LIMIT 1"));

$bmi_cat = $bmi_row['category'] ?? 'Normal';
$goal_type = $goal_row['goal_type'] ?? 'general_fitness';
$activity_level = $goal_row['activity_level'] ?? 'moderate';


$bmi_val = (float)($bmi_row['bmi_value'] ?? 22.0);
$weight_val = (float)($u['weight_kg'] ?? 65.0);
$recs = get_ai_recommended_exercises($conn, $bmi_cat, $goal_type, $activity_level, $bmi_val, $weight_val);
$advice_list = get_ai_advice_summary($bmi_cat, $goal_type, $activity_level);


include '../includes/user_header.php';
?>
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-slate-900">BMI Calculator & AI Exercise Coach</h1>
    <p class="text-sm text-slate-500">Calculate your BMI and get personalized exercise recommendations.</p>
</div>
<?php show_flash(); ?>

<div class="grid lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <h2 class="font-bold text-slate-900 mb-4">Calculate BMI</h2>
        <form action="/smart_fitness/src/user/bmi_handler.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Height (cm)</label>
                <input type="number" step="0.1" name="height_cm" required value="<?= htmlspecialchars($u['height_cm'] ?? '') ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Weight (kg)</label>
                <input type="number" step="0.1" name="weight_kg" required value="<?= htmlspecialchars($u['weight_kg'] ?? '') ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-xl transition">Calculate & Save</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-gradient-to-br from-emerald-600 to-teal-700 text-white p-6 rounded-2xl shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <div>
                <div class="text-emerald-100 text-xs uppercase font-semibold">Current BMI & Category</div>
                <div class="text-4xl font-extrabold mt-1">
                    <?= $bmi_row ? $bmi_row['bmi_value'] : '—' ?>
                    <span class="text-base font-semibold bg-white/20 px-3 py-1 rounded-full ml-2"><?= htmlspecialchars($bmi_cat) ?></span>
                </div>
            </div>
            <div class="text-right">
                <div class="text-emerald-100 text-xs uppercase font-semibold">Active Goal</div>
                <div class="text-lg font-bold"><?= format_goal_label($goal_type) ?></div>
            </div>
        </div>
        <div class="bg-white/10 rounded-xl p-4 space-y-2 text-sm">
            <div class="font-bold text-emerald-100">AI Health Notes</div>
            <?php foreach ($advice_list as $note): ?>
                <p>• <?= htmlspecialchars($note) ?></p>
            <?php endforeach; ?>
        </div>
        <form action="/smart_fitness/src/user/workout_handler.php" method="POST" class="mt-4">
            <input type="hidden" name="action" value="generate_ai_plan">
            <button type="submit" class="bg-orange-400 hover:bg-orange-500 text-slate-950 font-bold text-sm px-5 py-2.5 rounded-xl transition">Auto-Generate Workout Plan from AI Picks</button>
        </form>
    </div>
</div>

<h2 class="text-lg font-bold text-slate-900 mb-4">AI Recommended Exercises</h2>
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php foreach ($recs as $ex): ?>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-2">
                    <span class="text-xs font-bold uppercase px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700"><?= htmlspecialchars($ex['category']) ?></span>
                    <span class="text-xs font-semibold text-slate-500 capitalize"><?= htmlspecialchars($ex['difficulty']) ?></span>
                </div>
                <h3 class="font-bold text-slate-900"><?= htmlspecialchars($ex['name']) ?></h3>
                <p class="text-xs text-slate-600 mt-1.5"><?= htmlspecialchars($ex['description']) ?></p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Goal: <?= format_goal_label($ex['target_goal']) ?></span>
                <span class="font-bold text-orange-600"><?= $ex['calories_per_min'] ?> kcal/min</span>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php include '../includes/user_footer.php'; ?>
