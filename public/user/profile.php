<?php
require_once '../../config/db.php';
require_once '../../src/includes/auth_check.php';
require_once '../../src/includes/functions.php';
require_login();

$user_id = (int)$_SESSION['user_id'];
$page_title = "Profile & Goals — VitalFit";

$u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id"));
$g = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM fitness_goals WHERE user_id=$user_id AND status='active' ORDER BY created_at DESC LIMIT 1"));

include '../includes/user_header.php';
?>
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-slate-900">Profile & Fitness Goals</h1>
    <p class="text-sm text-slate-500">Keep your body metrics and goals up to date for better AI recommendations.</p>
</div>
<?php show_flash(); ?>

<div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <h2 class="font-bold text-slate-900 mb-4">Personal Profile</h2>
        <form action="/smart_fitness/src/user/profile_handler.php" method="POST" class="space-y-4">
            <input type="hidden" name="action" value="update_profile">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Full Name</label>
                <input type="text" name="full_name" required value="<?= htmlspecialchars($u['full_name']) ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Age</label>
                    <input type="number" name="age" value="<?= htmlspecialchars($u['age'] ?? '') ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Gender</label>
                    <select name="gender" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                        <option value="male" <?= ($u['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Male</option>
                        <option value="female" <?= ($u['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Female</option>
                        <option value="other" <?= ($u['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Height (cm)</label>
                    <input type="number" step="0.1" name="height_cm" value="<?= htmlspecialchars($u['height_cm'] ?? '') ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Weight (kg)</label>
                    <input type="number" step="0.1" name="weight_kg" value="<?= htmlspecialchars($u['weight_kg'] ?? '') ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-xl text-sm">Save Profile</button>
        </form>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <h2 class="font-bold text-slate-900 mb-4">Fitness Goal</h2>
        <form action="/smart_fitness/src/user/profile_handler.php" method="POST" class="space-y-4">
            <input type="hidden" name="action" value="save_goal">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Primary Goal</label>
                <select name="goal_type" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                    <?php foreach (['weight_loss','muscle_gain','endurance','flexibility','general_fitness'] as $gt): ?>
                        <option value="<?= $gt ?>" <?= ($g['goal_type'] ?? '') === $gt ? 'selected' : '' ?>><?= format_goal_label($gt) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Target Weight (kg)</label>
                <input type="number" step="0.1" name="target_weight_kg" value="<?= htmlspecialchars($g['target_weight_kg'] ?? '') ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Activity Level</label>
                <select name="activity_level" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                    <?php foreach (['sedentary','light','moderate','active'] as $al): ?>
                        <option value="<?= $al ?>" <?= ($g['activity_level'] ?? 'moderate') === $al ? 'selected' : '' ?>><?= ucfirst($al) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2.5 rounded-xl text-sm">Update Goal</button>
        </form>
    </div>
</div>
<?php include '../includes/user_footer.php'; ?>
