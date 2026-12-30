<?php
require_once '../../config/db.php';
require_once '../../src/includes/auth_check.php';
require_once '../../src/includes/functions.php';
require_admin();

$page_title = "Manage Users — VitalFit Admin";
$res = mysqli_query($conn, "SELECT id, full_name, email, role, created_at FROM users ORDER BY created_at DESC");

include '../includes/admin_header.php';
?>
<h1 class="text-2xl font-extrabold text-white mb-6">Manage Users</h1>
<?php show_flash(); ?>
<div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="text-xs text-slate-400 uppercase bg-slate-800/60">
            <tr><th class="px-5 py-3">Name</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Role</th><th class="px-5 py-3">Joined</th><th class="px-5 py-3 text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            <?php while ($u = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td class="px-5 py-3.5 font-semibold text-white"><?= htmlspecialchars($u['full_name']) ?></td>
                    <td class="px-5 py-3.5 text-slate-300"><?= htmlspecialchars($u['email']) ?></td>
                    <td class="px-5 py-3.5"><span class="px-2.5 py-0.5 rounded-full text-xs font-bold <?= $u['role']==='admin' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-700 text-slate-200' ?>"><?= $u['role'] ?></span></td>
                    <td class="px-5 py-3.5 text-slate-400 text-xs"><?= date('Y-m-d', strtotime($u['created_at'])) ?></td>
                    <td class="px-5 py-3.5 text-right">
                        <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                            <a href="/smart_fitness/src/admin/user_handler.php?action=delete&id=<?= $u['id'] ?>" onclick="return confirm('Delete user?')" class="text-xs text-rose-400 hover:underline">Delete</a>
                        <?php else: ?>
                            <span class="text-xs text-slate-500">Current</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/admin_footer.php'; ?>
