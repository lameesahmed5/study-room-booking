<?php
require_once 'includes/functions.php';
requireStudent();

$roomModel = new Room($db);
$bookingModel = new Booking($db);
$rooms = $roomModel->getAll();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomId = $_POST['room_id'];
    $date = $_POST['booking_date'];
    $time = $_POST['start_time'] ?? '';

    if ($roomId === '' || $date === '' || $time === '') {
        $error = 'يرجى اختيار القاعة والتاريخ والساعة.';
    } elseif (isPastDate($date)) {
        $error = 'لا يمكن الحجز في تاريخ سابق.';
    } elseif ($bookingModel->isSlotTaken($roomId, $date, $time)) {
        $error = 'هذه الساعة محجوزة مسبقاً، اختر ساعة أخرى.';
    } else {
        $bookingModel->create($_SESSION['user_id'], $roomId, $date, $time);
        $message = 'تم الحجز بنجاح.';
    }
}

$pageTitle = 'حجز قاعة';
require 'includes/header.php';
?>

<section class="box form-box">
    <h1>حجز قاعة</h1>

    <?php if ($message !== ''): ?>
        <p class="success"><?= $message ?> <a href="my-bookings.php">عرض حجوزاتي</a></p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form id="book-form" method="post" action="book.php">
        <label for="room_id">القاعة</label>
        <select id="room_id" name="room_id">
            <option value="">-- اختر القاعة --</option>
            <?php foreach ($rooms as $room): ?>
                <option value="<?= $room['id'] ?>" <?= ($room['id'] == ($_GET['room'] ?? '')) ? 'selected' : '' ?>>
                    <?= e($room['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="booking_date">التاريخ</label>
        <input type="date" id="booking_date" name="booking_date" min="<?= date('Y-m-d') ?>">

        <label>الساعة</label>
        <div id="slots">اختر القاعة والتاريخ لعرض الساعات.</div>

        <button type="submit" class="btn">تأكيد الحجز</button>
    </form>
</section>

<?php require 'includes/footer.php'; ?>
