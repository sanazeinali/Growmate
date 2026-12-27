<?php /* داشبورد کاربر */ ?>
<h1>خوش آمدید <?= e($user['first_name']) ?></h1>
<p>انجام نشده: <?= $counts['todo'] ?> | در حال انجام: <?= $counts['doing'] ?> | انجام شده: <?= $counts['done'] ?></p>
<h3>پیشرفت هدف‌های من</h3>
<?php require __DIR__ . '/goals/list.php'; ?>
<h3>پیشرفت هدف‌های گروهی</h3>
<?php $goals = $groupGoals; require __DIR__ . '/goals/list.php'; ?>
