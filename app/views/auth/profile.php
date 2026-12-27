<?php /* ویرایش پروفایل و رمز */ ?>
<h2>ویرایش پروفایل</h2>
<?php require __DIR__ . '/../partials/errors.php'; ?>
<p style="color: green"><?= e($message) ?></p>
<form method="post">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <p>نام: <input name="first_name" value="<?= e($old['first_name']) ?>" required></p>
    <p>نام خانوادگی: <input name="last_name" value="<?= e($old['last_name']) ?>" required></p>
    <p>ایمیل: <input type="email" name="email" value="<?= e($old['email']) ?>" required></p>
    <p>رمز فعلی (برای تغییر ایمیل یا رمز): <input type="password" name="current_password"></p>
    <p>رمز جدید: <input type="password" name="password" autocomplete="new-password"></p>
    <p>تکرار رمز جدید: <input type="password" name="confirm_password" autocomplete="new-password"></p>
    <button>ذخیره</button>
</form>
