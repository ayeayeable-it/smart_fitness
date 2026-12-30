<?php
require_once '../../config/db.php';
require_once '../../src/includes/auth_check.php';
require_once '../../src/includes/functions.php';
require_admin();

$page_title = "Manage Gym Classes — VitalFit Admin";
$trainers = mysqli_query($conn, "SELECT id, name FROM trainers ORDER BY name ASC");
$classes = mysqli_query($conn, "SELECT gc.*, t.name AS trainer_name,
    (SELECT COUNT(*) FROM class_bookings cb WHERE cb.class_id=gc.id AND cb.booking_status='booked') AS booked
    FROM gym_classes gc JOIN trainers t ON gc.trainer_id=t.id ORDER BY gc.schedule_datetime DESC");

include '../includes/admin_header.php';
?>
<h1 class="text-2xl font-extrabold text-white mb-6">Gym Classes</h1>
<?php show_flash(); ?>

<form action="/smart_fitness/src/admin/class_handler.php" method="POST" class="bg-slate-900 border border-slate-800 p-5 rounded-2xl mb-6 grid md:grid-cols-2 gap-3">
    <input type="hidden" name="action" value="add">
    <input type="text" name="title" required placeholder="Class title" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
    <select name="trainer_id" required class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
        <?php while ($tr = mysqli_fetch_assoc($trainers)): ?>
            <option value="<?= $tr['id'] ?>"><?= htmlspecialchars($tr['name']) ?></option>
        <?php endwhile; ?>
    </select>
    <input type="datetime-local" name="schedule_datetime" required class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
    <input type="number" name="capacity" value="20" min="1" placeholder="Capacity" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
    <input type="text" name="description" placeholder="Short description" class="md:col-span-2 bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
    <button type="submit" class="md:col-span-2 bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-sm py-2.5 rounded-xl">Schedule Class</button>
</form>

<div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="text-xs text-slate-400 uppercase bg-slate-800/60">
            <tr><th class="px-5 py-3">Class</th><th class="px-5 py-3">Trainer</th><th class="px-5 py-3">Schedule</th><th class="px-5 py-3">Booked</th><th></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            <?php while ($c = mysqli_fetch_assoc($classes)): ?>
                <tr>
                    <td class="px-5 py-3 font-semibold text-white"><?= htmlspecialchars($c['title']) ?></td>
                    <td class="px-5 py-3 text-emerald-400"><?= htmlspecialchars($c['trainer_name']) ?></td>
                    <td class="px-5 py-3 text-slate-300 text-xs"><?= date('M d, Y H:i', strtotime($c['schedule_datetime'])) ?></td>
                    <td class="px-5 py-3"><?= $c['booked'] ?> / <?= $c['capacity'] ?></td>
                    <td class="px-5 py-3 text-right"><a href="/smart_fitness/src/admin/class_handler.php?action=delete&id=<?= $c['id'] ?>" class="text-xs text-rose-400 hover:underline">Delete</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/admin_footer.php'; ?>
