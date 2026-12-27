<?php /* تایم‌لاین هدف‌ها بر اساس تاریخ شروع و پایان */ ?>
<h2>تایم‌لاین</h2>
<?php foreach ($dated as $goal): ?>
    <div style="margin-bottom: 16px">
        <a href="index.php?page=goal&id=<?= (int) $goal['id'] ?>"><?= e($goal['title']) ?></a>
        <?= $goal['group_name'] ? '[' . e($goal['group_name']) . ']' : '[شخصی]' ?>
        — <?= e($goal['from']) ?> تا <?= e($goal['to']) ?> — <?= progress($goal) ?>٪
        <div style="background: #eee">
            <div style="margin-right: <?= $goal['offset'] ?>%; width: <?= $goal['width'] ?>%; height: 14px; background: #4a90d9"></div>
        </div>
    </div>
<?php endforeach; ?>

<?php if ($undated): ?>
    <h3>بدون تاریخ</h3>
    <ul>
    <?php foreach ($undated as $goal): ?>
        <li><a href="index.php?page=goal&id=<?= (int) $goal['id'] ?>"><?= e($goal['title']) ?></a></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php if (!$dated && !$undated): ?>
    <p>هنوز هدفی ندارید.</p>
<?php endif; ?>
