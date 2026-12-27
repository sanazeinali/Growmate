<?php /* فیلدهای مشترک فرم تسک */ ?>
<p>عنوان: <input name="title" maxlength="200" value="<?= e($task['title'] ?? '') ?>" required></p>
<p>توضیح: <textarea name="description"><?= e($task['description'] ?? '') ?></textarea></p>
<p>اهمیت (۱ تا ۵): <input type="number" name="importance" min="1" max="5" value="<?= (int) ($task['importance'] ?? 3) ?>"></p>
<p>فوریت (۱ تا ۵): <input type="number" name="urgency" min="1" max="5" value="<?= (int) ($task['urgency'] ?? 3) ?>"></p>
<p>مهلت: <input type="date" name="due_date" value="<?= e($task['due_date'] ?? '') ?>"></p>
