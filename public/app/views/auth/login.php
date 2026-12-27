<?php /* فرم ورود */ ?>
<h2>ورود</h2>
<?php require __DIR__ . '/../partials/errors.php'; ?>
<form method="post">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <p>ایمیل: <input type="email" name="email" value="<?= e($email) ?>" required></p>
    <p>رمز عبور: <input type="password" name="password" required></p>
    <button>ورود</button>
</form>
<p><a href="index.php?page=register">ثبت‌نام</a></p>
