<?php
require_once '../../config/db.php';
require_once '../../src/includes/auth_check.php';
require_once '../../src/includes/functions.php';
require_admin();

$page_title = "Manage Trainers — VitalFit Admin";
$res = mysqli_query($conn, "SELECT * FROM trainers ORDER BY created_at DESC");

include '../includes/admin_header.php';
?>
<h1 class="text-2xl font-extrabold text-white mb-6">Trainers</h1>
<?php show_flash(); ?>

<form action="/smart_fitness/src/admin/trainer_handler.php" method="POST" class="bg-slate-900 border border-slate-800 p-5 rounded-2xl mb-6 grid md:grid-cols-4 gap-3">
    <input type="hidden" name="action" value="add">
    <input type="text" name="name" required placeholder="Trainer name" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
    <input type="text" name="specialization" required placeholder="Specialization" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
    <input type="email" name="email" placeholder="Email" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
    <input type="text" name="phone" placeholder="Phone" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
    <button type="submit" class="md:col-span-4 bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-sm py-2.5 rounded-xl">Add Trainer</button>
</form>

<div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="text-xs text-slate-400 uppercase bg-slate-800/60">
            <tr><th class="px-5 py-3">Name</th><th class="px-5 py-3">Specialization</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Phone</th><th></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            <?php while ($t = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td class="px-5 py-3 font-semibold text-white"><?= htmlspecialchars($t['name']) ?></td>
                    <td class="px-5 py-3 text-emerald-400"><?= htmlspecialchars($t['specialization']) ?></td>
                    <td class="px-5 py-3 text-slate-300"><?= htmlspecialchars($t['email']) ?></td>
                    <td class="px-5 py-3 text-slate-300"><?= htmlspecialchars($t['phone']) ?></td>
                    <td class="px-5 py-3 text-right"><a href="/smart_fitness/src/admin/trainer_handler.php?action=delete&id=<?= $t['id'] ?>" class="text-xs text-rose-400 hover:underline">Delete</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/admin_footer.php'; ?>
