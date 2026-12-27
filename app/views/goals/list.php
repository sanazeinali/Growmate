<?php /* فهرست هدف‌ها با درصد پیشرفت */ ?>
<ul>
<?php foreach ($goals as $item): ?>
    <li>
        <a href="index.php?page=goal&id=<?= (int) $item['id'] ?>"><?= e($item['title']) ?></a>
        <?= $item['group_name'] ? '[' . e($item['group_name']) . ']' : '' ?>
        — پیشرفت: <?= progress($item) ?>٪
        <?= $item['status'] === 'done' ? '(انجام‌شده)' : '' ?>
    </li>
<?php endforeach; ?>
</ul>
