<?php
require_once 'includes/functions.php';
requireStudent();

$bookingModel = new Booking($db);
$bookings = $bookingModel->getByUser($_SESSION['user_id']);

$pageTitle = 'حجوزاتي';
require 'includes/header.php';
?>

<section>
    <h1>حجوزاتي</h1>

    <?php if (count($bookings) === 0): ?>
        <p>لا توجد لديك حجوزات. <a href="book.php">احجز الآن</a></p>
    <?php else: ?>
        <table>
            <tr>
                <th>القاعة</th>
                <th>التاريخ</th>
                <th>الساعة</th>
                <th>إلغاء</th>
            </tr>
            <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?= e($booking['name']) ?></td>
                    <td><?= $booking['booking_date'] ?></td>
                    <td><?= $booking['start_time'] ?></td>
                    <td><button class="btn btn-red cancel-btn" data-id="<?= $booking['id'] ?>">إلغاء</button></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</section>

<?php require 'includes/footer.php'; ?>
