<?php
require_once 'includes/functions.php';
requireAdmin();

$roomModel = new Room($db);
$bookingModel = new Booking($db);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    if ($action === 'delete') {
        $roomModel->delete($_POST['id']);
        $message = 'تم حذف القاعة.';
    } elseif (trim($_POST['name']) === '' || trim($_POST['building']) === '' || $_POST['capacity'] < 1) {
        $message = 'يرجى تعبئة جميع الحقول بشكل صحيح.';
    } elseif ($action === 'add') {
        $roomModel->create($_POST['name'], $_POST['building'], $_POST['capacity'], $_POST['image']);
        $message = 'تمت إضافة القاعة.';
    } else {
        $roomModel->update($_POST['id'], $_POST['name'], $_POST['building'], $_POST['capacity'], $_POST['image']);
        $message = 'تم تعديل القاعة.';
    }
}

$editRoom = null;
if (isset($_GET['edit'])) {
    $editRoom = $roomModel->getById($_GET['edit']);
}

$rooms = $roomModel->getAll();
$bookings = $bookingModel->getAll();

$pageTitle = 'لوحة التحكم';
require 'includes/header.php';
?>

<h1>لوحة التحكم</h1>

<?php if ($message !== ''): ?>
    <p class="success"><?= $message ?></p>
<?php endif; ?>

<section class="box form-box">
    <h2><?= $editRoom ? 'تعديل قاعة' : 'إضافة قاعة' ?></h2>

    <form method="post" action="admin.php">
        <input type="hidden" name="action" value="<?= $editRoom ? 'update' : 'add' ?>">
        <input type="hidden" name="id" value="<?= $editRoom['id'] ?? '' ?>">

        <label for="name">اسم القاعة</label>
        <input type="text" id="name" name="name" value="<?= e($editRoom['name'] ?? '') ?>">

        <label for="building">المبنى</label>
        <input type="text" id="building" name="building" value="<?= e($editRoom['building'] ?? '') ?>">

        <label for="capacity">السعة</label>
        <input type="number" id="capacity" name="capacity" min="1" value="<?= $editRoom['capacity'] ?? '' ?>">

        <label for="image">الصورة</label>
        <select id="image" name="image">
            <?php foreach (['room1.svg', 'room2.svg', 'room3.svg', 'room4.svg'] as $image): ?>
                <option <?= ($image === ($editRoom['image'] ?? '')) ? 'selected' : '' ?>><?= $image ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn">حفظ</button>
    </form>
</section>

<section>
    <h2>القاعات</h2>
    <table>
        <tr>
            <th>الاسم</th>
            <th>المبنى</th>
            <th>السعة</th>
            <th>إجراءات</th>
        </tr>
        <?php foreach ($rooms as $room): ?>
            <tr>
                <td><?= e($room['name']) ?></td>
                <td><?= e($room['building']) ?></td>
                <td><?= $room['capacity'] ?></td>
                <td>
                    <a href="admin.php?edit=<?= $room['id'] ?>" class="btn">تعديل</a>
                    <form method="post" action="admin.php" class="inline" onsubmit="return confirm('سيتم حذف القاعة وحجوزاتها. متأكد؟');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $room['id'] ?>">
                        <button type="submit" class="btn btn-red">حذف</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</section>

<section>
    <h2>جميع الحجوزات</h2>
    <table>
        <tr>
            <th>الطالبة</th>
            <th>القاعة</th>
            <th>التاريخ</th>
            <th>الساعة</th>
        </tr>
        <?php foreach ($bookings as $booking): ?>
            <tr>
                <td><?= e($booking['full_name']) ?></td>
                <td><?= e($booking['name']) ?></td>
                <td><?= $booking['booking_date'] ?></td>
                <td><?= $booking['start_time'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</section>

<?php require 'includes/footer.php'; ?>
