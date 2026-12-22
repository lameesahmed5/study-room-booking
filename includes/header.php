<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> | قاعات المذاكرة</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <a href="index.php" class="logo">قاعات المذاكرة</a>

    <nav>
        <a href="index.php">الرئيسية</a>

        <?php if (isAdmin()): ?>
            <a href="admin.php">لوحة التحكم</a>
        <?php elseif (isLoggedIn()): ?>
            <a href="book.php">حجز قاعة</a>
            <a href="my-bookings.php">حجوزاتي</a>
        <?php endif; ?>

        <?php if (isLoggedIn()): ?>
            <a href="logout.php">خروج</a>
        <?php else: ?>
            <a href="login.php">دخول</a>
            <a href="register.php">حساب جديد</a>
        <?php endif; ?>
    </nav>
</header>

<main>
