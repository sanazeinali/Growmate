<?php /* تسک‌های شخصی و سپرده‌شده */ ?>
<?php require __DIR__ . '/../partials/errors.php'; ?>
<?php $all = $tasks; $members = []; ?>

<h2>سپرده‌شده به من (گروهی)</h2>
<ul>
<?php foreach ($assigned as $item): $canManage = false; ?>
    <li><?php require __DIR__ . '/item.php'; ?></li>
<?php endforeach; ?>
</ul>

<h2>تسک‌های شخصی من</h2>
<?php $tasks = $all; $canManage = true; require __DIR__ . '/list.php'; ?>
<h3>تسک جدید (بدون هدف)</h3>
<?php $goalId = null; require __DIR__ . '/create.php'; ?>
