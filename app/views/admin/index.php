<?php /* آمار کاربران و مدیریت گروه‌ها */ ?>
<h2>پنل ادمین</h2>
<?php require __DIR__ . '/../partials/errors.php'; ?>
<h3>کاربران</h3>
<table border="1" cellpadding="6">
    <tr><th>نام</th><th>ایمیل</th><th>کل تسک‌ها</th><th>انجام‌شده</th><th></th></tr>
<?php foreach ($users as $user): ?>
    <tr>
        <td><?= e($user['first_name'] . ' ' . $user['last_name']) ?></td>
        <td><?= e($user['email']) ?></td>
        <td><?= (int) $user['total_tasks'] ?></td>
        <td><?= (int) $user['done_tasks'] ?></td>
        <td>
        <?php if ($user['id'] !== Auth::id()): ?>
            <form method="post" action="index.php?page=admin&action=deleteUser">
                <?php require __DIR__ . '/../partials/csrf.php'; ?>
                <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                <button>حذف</button>
            </form>
        <?php endif; ?>
        </td>
    </tr>
<?php endforeach; ?>
</table>
<h3>گروه‌ها</h3>
<ul>
<?php foreach ($groups as $group): ?>
    <li>
        <?= e($group['name']) ?> (سازنده: <?= e($group['owner_email']) ?>)
        <form method="post" action="index.php?page=admin&action=deleteGroup" style="display: inline">
            <?php require __DIR__ . '/../partials/csrf.php'; ?>
            <input type="hidden" name="id" value="<?= (int) $group['id'] ?>">
            <button>حذف</button>
        </form>
    </li>
<?php endforeach; ?>
</ul>
