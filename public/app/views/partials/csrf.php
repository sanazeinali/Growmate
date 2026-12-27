<?php /* فیلد مخفی توکن CSRF در فرم‌ها */ ?>
<input type="hidden" name="csrf" value="<?= e(Auth::csrfToken()) ?>">
