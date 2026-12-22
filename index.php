<?php
require_once 'includes/functions.php';

$roomModel = new Room($db);
$rooms = $roomModel->getAll();

$pageTitle = 'الرئيسية';
require 'includes/header.php';
?>

<section class="box">
    <h1>احجز قاعة المذاكرة بسهولة</h1>
    <p>اختر القاعة والتاريخ والساعة واحجز مباشرة. الحجز بالساعة من 8 صباحاً حتى 4 عصراً.</p>
</section>

<section>
    <h2>القاعات</h2>

    <div class="rooms">
        <?php foreach ($rooms as $room): ?>
            <article class="room">
                <img src="images/<?= e($room['image']) ?>" alt="<?= e($room['name']) ?>">
                <h3><?= e($room['name']) ?></h3>
                <p>المبنى: <?= e($room['building']) ?></p>
                <p>السعة: <?= e($room['capacity']) ?> أشخاص</p>
                <a href="book.php?room=<?= e($room['id']) ?>" class="btn">احجز</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
