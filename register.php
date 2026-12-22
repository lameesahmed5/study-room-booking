<?php
require_once 'includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $userModel = new User($db);

    if ($fullName === '' || $email === '' || strlen($password) < 8) {
        $error = 'يرجى تعبئة جميع الحقول، وكلمة المرور 8 أحرف على الأقل.';
    } elseif ($userModel->emailExists($email)) {
        $error = 'هذا البريد مسجل مسبقاً.';
    } else {
        $userModel->register($fullName, $email, $password);
        redirect('login.php');
    }
}

$pageTitle = 'حساب جديد';
require 'includes/header.php';
?>

<section class="box form-box">
    <h1>إنشاء حساب جديد</h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <ul class="error" id="errors"></ul>

    <form id="register-form" method="post" action="register.php">
        <label for="full_name">الاسم الكامل</label>
        <input type="text" id="full_name" name="full_name">

        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email">

        <label for="password">كلمة المرور (8 أحرف على الأقل)</label>
        <input type="password" id="password" name="password">

        <button type="submit" class="btn">تسجيل</button>
    </form>

    <p>لديك حساب؟ <a href="login.php">سجّل الدخول</a></p>
</section>

<?php require 'includes/footer.php'; ?>
