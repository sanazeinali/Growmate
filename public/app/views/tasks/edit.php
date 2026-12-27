<?php /* ویرایش تسک */ ?>
<h2>ویرایش تسک</h2>
<?php require __DIR__ . '/../partials/errors.php'; ?>
<form method="post">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <?php require __DIR__ . '/fields.php'; ?>
    <button>ذخیره</button>
</form>
