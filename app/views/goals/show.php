<?php /* جزئیات هدف و تسک‌هایش */ ?>
<h2><?= e($goal['title']) ?></h2>
<p>پیشرفت: <?= progress($goal) ?>٪</p>
<?php require __DIR__ . '/../partials/errors.php'; ?>

<h3>تسک‌ها</h3>
<?php require __DIR__ . '/../tasks/list.php'; ?>

<?php if ($canManage): ?>
<h3>تسک جدید</h3>
<?php $goalId = $goal['id']; require __DIR__ . '/../tasks/create.php'; ?>

<h3>ویرایش هدف</h3>
<form method="post" action="index.php?page=goal&action=update&id=<?= (int) $goal['id'] ?>">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <?php require __DIR__ . '/fields.php'; ?>
    <p>وضعیت:
        <select name="status">
            <option value="active">فعال</option>
            <option value="done" <?= $goal['status'] === 'done' ? 'selected' : '' ?>>انجام‌شده</option>
        </select>
    </p>
    <button>ذخیره</button>
</form>
<form method="post" action="index.php?page=goal&action=delete&id=<?= (int) $goal['id'] ?>">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <button>حذف هدف و تسک‌هایش</button>
</form>
<?php endif; ?>
