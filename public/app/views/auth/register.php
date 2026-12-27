<?php /* فرم ثبت‌نام */ ?>
<h2>ایجاد حساب کاربری</h2>
<?php require __DIR__ . '/../partials/errors.php'; ?>
<form method="post">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <p>نام: <input name="first_name" value="<?= e($old['first_name']) ?>" required></p>
    <p>نام خانوادگی: <input name="last_name" value="<?= e($old['last_name']) ?>" required></p>
    <p>ایمیل: <input type="email" name="email" value="<?= e($old['email']) ?>" required></p>
    <p>رمز عبور: <input type="password" name="password" autocomplete="new-password" required></p>
    <p>تکرار رمز: <input type="password" name="confirm_password" autocomplete="new-password" required></p>
    <button>ثبت‌نام</button>
</form>
<p><a href="index.php?page=login">حساب دارید؟ وارد شوید</a></p>
