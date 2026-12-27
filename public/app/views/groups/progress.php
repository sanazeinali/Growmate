<?php /* وظایف هر عضو و درصد پیشرفتش */ ?>
<h2>پیشرفت اعضای <?= e($group['name']) ?></h2>
<p><a href="index.php?page=group&id=<?= (int) $group['id'] ?>">بازگشت به گروه</a></p>

<?php foreach ($members as $member): ?>
    <h3><?= e($member['first_name'] . ' ' . $member['last_name']) ?></h3>
    <?php if ($member['total']): ?>
        <progress value="<?= $member['percent'] ?>" max="100"></progress>
        <?= $member['percent'] ?>٪ (<?= $member['done'] ?> از <?= $member['total'] ?>)
        <ul>
        <?php foreach ($member['tasks'] as $task): ?>
            <li><?= e($task['title']) ?> — <?= Task::STATUS_LABELS[$task['status']] ?></li>
        <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>هنوز تسکی به این عضو سپرده نشده.</p>
    <?php endif; ?>
<?php endforeach; ?>
