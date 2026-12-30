<?php
require_once '../../config/db.php';
require_once '../../src/includes/auth_check.php';
require_once '../../src/includes/functions.php';
require_login();

$user_id = (int)$_SESSION['user_id'];
$page_title = "Gym Classes — VitalFit";

$sql = "SELECT gc.*, t.name AS trainer_name, t.specialization,
        (SELECT COUNT(*) FROM class_bookings cb WHERE cb.class_id=gc.id AND cb.booking_status='booked') AS booked_count,
        (SELECT booking_status FROM class_bookings cb2 WHERE cb2.class_id=gc.id AND cb2.user_id=$user_id LIMIT 1) AS my_status
        FROM gym_classes gc
        JOIN trainers t ON gc.trainer_id = t.id
        WHERE gc.status = 'scheduled'
        ORDER BY gc.schedule_datetime ASC";
$res = mysqli_query($conn, $sql);

include '../includes/user_header.php';
?>
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-slate-900">Gym Classes</h1>
    <p class="text-sm text-slate-500">Reserve your spot or cancel upcoming sessions.</p>
</div>
<?php show_flash(); ?>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
    <?php while ($c = mysqli_fetch_assoc($res)):
        $is_booked = ($c['my_status'] === 'booked');
        $spots_left = max(0, (int)$c['capacity'] - (int)$c['booked_count']);
    ?>
        <div class="bg-white p-6 rounded-2xl border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold bg-emerald-100 text-emerald-700 px-2.5 py-0.5 rounded-full">
                        <?= date('M d, H:i', strtotime($c['schedule_datetime'])) ?>
                    </span>
                    <span class="text-xs text-slate-500 font-medium"><?= $spots_left ?> spots left</span>
                </div>
                <h3 class="font-bold text-lg text-slate-900"><?= htmlspecialchars($c['title']) ?></h3>
                <p class="text-xs text-teal-700 font-semibold mt-0.5"><?= htmlspecialchars($c['trainer_name']) ?> · <?= htmlspecialchars($c['specialization']) ?></p>
                <p class="text-sm text-slate-600 mt-3"><?= htmlspecialchars($c['description']) ?></p>
            </div>
            <div class="mt-5">
                <?php if ($is_booked): ?>
                    <form action="/smart_fitness/src/user/class_booking_handler.php" method="POST">
                        <input type="hidden" name="action" value="cancel">
                        <input type="hidden" name="class_id" value="<?= $c['id'] ?>">
                        <button type="submit" class="w-full bg-rose-50 hover:bg-rose-100 text-rose-600 font-semibold text-sm py-2.5 rounded-xl transition">Cancel Booking</button>
                    </form>
                <?php else: ?>
                    <form action="/smart_fitness/src/user/class_booking_handler.php" method="POST">
                        <input type="hidden" name="action" value="book">
                        <input type="hidden" name="class_id" value="<?= $c['id'] ?>">
                        <button type="submit" <?= $spots_left === 0 ? 'disabled' : '' ?> class="w-full bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-300 text-white font-semibold text-sm py-2.5 rounded-xl transition">
                            <?= $spots_left === 0 ? 'Class Full' : 'Book Spot' ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>
<?php include '../includes/user_footer.php'; ?>
