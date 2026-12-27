<?php /* هدف‌های شخصی و فرم هدف جدید */ ?>
<h2>هدف‌های من</h2>
<?php require __DIR__ . '/../partials/errors.php'; ?>
<?php require __DIR__ . '/list.php'; ?>

<h3>هدف‌های گروهی من</h3>
<?php $goals = $groupGoals; require __DIR__ . '/list.php'; ?>

<h3>هدف جدید</h3>
<form method="post" action="index.php?page=goals&action=create">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <?php $goal = []; require __DIR__ . '/fields.php'; ?>
    <button>افزودن</button>
</form>
