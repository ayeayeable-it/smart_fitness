<?php
require_once '../../config/db.php';
require_once '../../src/includes/auth_check.php';
require_once '../../src/includes/functions.php';
require_admin();

$page_title = "Manage Bookings — VitalFit Admin";

// Filters
$status_filter = $_GET['status'] ?? '';
$class_filter = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;

$where = [];
if (in_array($status_filter, ['booked', 'cancelled'], true)) {
    $where[] = "cb.booking_status = '" . mysqli_real_escape_string($conn, $status_filter) . "'";
}
if ($class_filter > 0) {
    $where[] = "cb.class_id = $class_filter";
}
$where_sql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Summary counts
$total_bookings = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM class_bookings"))['c'];
$active_bookings = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM class_bookings WHERE booking_status='booked'"))['c'];
$cancelled_bookings = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM class_bookings WHERE booking_status='cancelled'"))['c'];

// Class list for filter dropdown
$class_list = mysqli_query($conn, "SELECT id, title FROM gym_classes ORDER BY schedule_datetime DESC");

// Fetch bookings
$sql = "SELECT cb.id, cb.booking_status, cb.booked_at,
               u.full_name AS user_name, u.email AS user_email,
               gc.title AS class_title, gc.schedule_datetime,
               t.name AS trainer_name
        FROM class_bookings cb
        JOIN users u ON cb.user_id = u.id
        JOIN gym_classes gc ON cb.class_id = gc.id
        JOIN trainers t ON gc.trainer_id = t.id
        $where_sql
        ORDER BY cb.booked_at DESC";
$bookings = mysqli_query($conn, $sql);

include '../includes/admin_header.php';
?>
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-white">Booking Management</h1>
    <p class="text-sm text-slate-400">Monitor, filter, cancel, restore, or delete member class bookings.</p>
</div>
<?php show_flash(); ?>

<!-- Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl">
        <div class="text-xs text-slate-400 uppercase font-semibold">Total Bookings</div>
        <div class="text-3xl font-extrabold text-white mt-1"><?= $total_bookings ?></div>
    </div>
    <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl">
        <div class="text-xs text-slate-400 uppercase font-semibold">Active (Booked)</div>
        <div class="text-3xl font-extrabold text-emerald-400 mt-1"><?= $active_bookings ?></div>
    </div>
    <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl">
        <div class="text-xs text-slate-400 uppercase font-semibold">Cancelled</div>
        <div class="text-3xl font-extrabold text-rose-400 mt-1"><?= $cancelled_bookings ?></div>
    </div>
</div>

<!-- Filter Bar -->
<form method="GET" class="bg-slate-900 border border-slate-800 p-4 rounded-2xl mb-6 flex flex-wrap items-center gap-3">
    <select name="status" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
        <option value="">All Statuses</option>
        <option value="booked" <?= $status_filter === 'booked' ? 'selected' : '' ?>>Booked</option>
        <option value="cancelled" <?= $status_filter === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
    </select>
    <select name="class_id" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white">
        <option value="0">All Gym Classes</option>
        <?php while ($cl = mysqli_fetch_assoc($class_list)): ?>
            <option value="<?= $cl['id'] ?>" <?= $class_filter === (int)$cl['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($cl['title']) ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-sm px-5 py-2 rounded-xl transition">Filter</button>
    <?php if ($status_filter !== '' || $class_filter > 0): ?>
        <a href="bookings.php" class="text-xs text-slate-400 hover:text-white px-2">Reset</a>
    <?php endif; ?>
</form>

<!-- Bookings Table -->
<div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-xs text-slate-400 uppercase bg-slate-800/60">
            <tr>
                <th class="px-5 py-3">Member</th>
                <th class="px-5 py-3">Class & Trainer</th>
                <th class="px-5 py-3">Schedule</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Booked At</th>
                <th class="px-5 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            <?php if ($bookings && mysqli_num_rows($bookings) > 0): ?>
                <?php while ($b = mysqli_fetch_assoc($bookings)): ?>
                    <tr>
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-white"><?= htmlspecialchars($b['user_name']) ?></div>
                            <div class="text-xs text-slate-400"><?= htmlspecialchars($b['user_email']) ?></div>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-emerald-400"><?= htmlspecialchars($b['class_title']) ?></div>
                            <div class="text-xs text-slate-400"><?= htmlspecialchars($b['trainer_name']) ?></div>
                        </td>
                        <td class="px-5 py-3.5 text-slate-300 text-xs">
                            <?= date('M d, Y H:i', strtotime($b['schedule_datetime'])) ?>
                        </td>
                        <td class="px-5 py-3.5">
                            <?php if ($b['booking_status'] === 'booked'): ?>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-400">Booked</span>
                            <?php else: ?>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-500/20 text-rose-400">Cancelled</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5 text-slate-400 text-xs">
                            <?= date('M d, H:i', strtotime($b['booked_at'])) ?>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <form action="/smart_fitness/src/admin/booking_handler.php" method="POST" class="inline">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                <?php if ($b['booking_status'] === 'booked'): ?>
                                    <input type="hidden" name="booking_status" value="cancelled">
                                    <button type="submit" class="text-xs font-semibold text-amber-400 hover:underline mr-3">Cancel</button>
                                <?php else: ?>
                                    <input type="hidden" name="booking_status" value="booked">
                                    <button type="submit" class="text-xs font-semibold text-emerald-400 hover:underline mr-3">Restore</button>
                                <?php endif; ?>
                            </form>
                            <a href="/smart_fitness/src/admin/booking_handler.php?action=delete&id=<?= $b['id'] ?>" onclick="return confirm('Delete this booking record?')" class="text-xs font-semibold text-rose-400 hover:underline">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="px-5 py-8 text-center text-slate-500 text-sm">No bookings found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/admin_footer.php'; ?>
