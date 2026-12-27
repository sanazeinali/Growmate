<?php /* یک تسک: وضعیت، دکمه‌ها و مسئول‌ها */ ?>
<strong><?= e($item['title']) ?></strong> — <?= Task::STATUS_LABELS[$item['status']] ?>
<?php if ($item['can_status']): ?>
<form method="post" action="index.php?page=tasks&action=status&id=<?= (int) $item['id'] ?>" style="display: inline">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <select name="status">
        <?php foreach (Task::STATUS_LABELS as $value => $label): ?>
            <option value="<?= $value ?>" <?= $item['status'] === $value ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
    </select>
    <button>ثبت</button>
</form>
<?php endif; ?>
<?php if ($canManage): ?>
<a href="index.php?page=tasks&action=edit&id=<?= (int) $item['id'] ?>">ویرایش</a>
<form method="post" action="index.php?page=tasks&action=delete&id=<?= (int) $item['id'] ?>" style="display: inline">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <button>حذف</button>
</form>
<?php endif; ?>

<?php foreach ($item['assignees'] as $person): ?>
    <div>
        مسئول: <?= e($person['first_name'] . ' ' . $person['last_name']) ?>
        <?php if ($canManage): ?>
        <form method="post" action="index.php?page=tasks&action=unassign&id=<?= (int) $item['id'] ?>" style="display: inline">
            <?php require __DIR__ . '/../partials/csrf.php'; ?>
            <input type="hidden" name="user_id" value="<?= (int) $person['id'] ?>">
            <button>×</button>
        </form>
        <?php endif; ?>
    </div>
<?php endforeach; ?>

<?php if ($canManage && $item['group_id']): ?>
<form method="post" action="index.php?page=tasks&action=assign&id=<?= (int) $item['id'] ?>">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <select name="user_id">
        <?php foreach ($members as $member): ?>
            <option value="<?= (int) $member['id'] ?>"><?= e($member['first_name'] . ' ' . $member['last_name']) ?></option>
        <?php endforeach; ?>
    </select>
    <button>تعیین مسئول</button>
</form>
<?php endif; ?>
