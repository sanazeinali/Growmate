<?php /* قالب اصلی و منوی بالای همه‌ی صفحه‌ها */ ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Growmate</title>
</head>
<body>
    <?php if (Auth::check()): ?>
        <nav>
            <a href="index.php?page=dashboard">داشبورد</a> |
            <a href="index.php?page=goals">هدف‌ها</a> |
            <a href="index.php?page=tasks">تسک‌ها</a> |
            <a href="index.php?page=groups">گروه‌ها</a> |
            <a href="index.php?page=timeline">تایم‌لاین</a> |
            <a href="index.php?page=matrix">ماتریس</a> |
            <?php if ($isAdmin): ?>
                <a href="index.php?page=admin">ادمین</a> |
            <?php endif; ?>
            <a href="index.php?page=profile">پروفایل</a>
            <form method="post" action="index.php?page=logout" style="display: inline">
                <?php require __DIR__ . '/../partials/csrf.php'; ?>
                <button>خروج</button>
            </form>
        </nav>
    <?php endif; ?>
    <?php require $viewFile; ?>
</body>
</html>
