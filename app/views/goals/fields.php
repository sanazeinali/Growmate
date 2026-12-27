<?php /* فیلدهای مشترک فرم هدف */ ?>
<p>عنوان: <input name="title" maxlength="200" value="<?= e($goal['title'] ?? '') ?>" required></p>
<p>توضیح: <textarea name="description"><?= e($goal['description'] ?? '') ?></textarea></p>
<p>شروع: <input type="date" name="start_date" value="<?= e($goal['start_date'] ?? '') ?>"></p>
<p>پایان: <input type="date" name="end_date" value="<?= e($goal['end_date'] ?? '') ?>"></p>
