<?php /* فرم تسک جدید */ ?>
<form method="post" action="index.php?page=tasks&action=create">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <input type="hidden" name="goal_id" value="<?= (int) ($goalId ?? 0) ?>">
    <input type="hidden" name="group_id" value="<?= (int) ($groupId ?? 0) ?>">
    <?php $task = []; require __DIR__ . '/fields.php'; ?>
    <button>افزودن تسک</button>
</form>
