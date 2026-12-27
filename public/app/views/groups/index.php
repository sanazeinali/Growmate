<?php /* گروه‌های من و پیوستن با کد */ ?>
<h2>گروه‌های من</h2>
<?php require __DIR__ . '/../partials/errors.php'; ?>
<ul>
<?php foreach ($groups as $group): ?>
    <li><a href="index.php?page=group&id=<?= (int) $group['id'] ?>"><?= e($group['name']) ?></a>
        (<?= $group['role'] === 'manager' ? 'مدیر' : 'عضو' ?>)</li>
<?php endforeach; ?>
</ul>
<form method="post" action="index.php?page=groups&action=create">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <input name="name" maxlength="100" placeholder="نام گروه" required>
    <button>ساخت گروه</button>
</form>

<h3>پیوستن با کد دعوت</h3>
<p style="color: green"><?= e($message) ?></p>
<form method="post" action="index.php?page=groups&action=join">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <input name="code" maxlength="8" placeholder="کد دعوت" required>
    <button>ارسال درخواست</button>
</form>
