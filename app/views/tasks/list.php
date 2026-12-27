<?php /* تسک‌های اصلی و زیر هر کدام زیرتسک‌ها */ ?>
<?php
// اول تسک‌های اصلی، زیر هر کدام زیرتسک‌هایش
$children = [];
foreach ($tasks as $row) {
    $children[$row['parent_task_id'] ?? 0][] = $row;
}
?>
<ul>
<?php foreach ($children[0] ?? [] as $parent): ?>
    <li>
        <?php $item = $parent; require __DIR__ . '/item.php'; ?>
        <ul>
        <?php foreach ($children[$parent['id']] ?? [] as $item): ?>
            <li><?php require __DIR__ . '/item.php'; ?></li>
        <?php endforeach; ?>
        </ul>
        <?php if ($canManage): ?>
        <form method="post" action="index.php?page=tasks&action=create">
            <?php require __DIR__ . '/../partials/csrf.php'; ?>
            <input type="hidden" name="parent_task_id" value="<?= (int) $parent['id'] ?>">
            <input type="hidden" name="importance" value="3">
            <input type="hidden" name="urgency" value="3">
            <input name="title" placeholder="زیرتسک جدید" maxlength="200" required>
            <button>+</button>
        </form>
        <?php endif; ?>
    </li>
<?php endforeach; ?>
</ul>
