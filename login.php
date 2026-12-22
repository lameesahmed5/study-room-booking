<?php
require_once 'includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userModel = new User($db);
    $user = $userModel->login(trim($_POST['email']), $_POST['password']);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            redirect('admin.php');
        } else {
            redirect('book.php');
        }
    } else {
        $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
    }
}

$pageTitle = 'تسجيل الدخول';
require 'includes/header.php';
?>

<section class="box form-box">
    <h1>تسجيل الدخول</h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <ul class="error" id="errors"></ul>

    <form id="login-form" method="post" action="login.php">
        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email">

        <label for="password">كلمة المرور</label>
        <input type="password" id="password" name="password">

        <button type="submit" class="btn">دخول</button>
    </form>

    <p>ليس لديك حساب؟ <a href="register.php">أنشئ حساباً</a></p>
</section>

<?php require 'includes/footer.php'; ?>
