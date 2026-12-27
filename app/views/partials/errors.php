<?php /* نمایش پیام‌های خطا */ ?>
<?php foreach ($errors as $error): ?>
    <p style="color: red"><?= e($error) ?></p>
<?php endforeach; ?>
