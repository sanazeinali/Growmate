<?php /* ماتریس اهمیت و فوریت */ ?>
<h2>ماتریس اولویت</h2>
<?php foreach ($boxes as $title => $tasks): ?>
    <h3><?= e($title) ?></h3>
    <ul>
    <?php foreach ($tasks as $task): ?>
        <li><?= e($task['title']) ?> <?= $task['due_date'] ? '— مهلت: ' . e($task['due_date']) : '' ?></li>
    <?php endforeach; ?>
    </ul>
<?php endforeach; ?>
