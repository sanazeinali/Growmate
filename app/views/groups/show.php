<?php /* پنل گروه: اعضا، درخواست‌ها، هدف‌ها و تسک‌ها */ ?>
<h2><?= e($group['name']) ?></h2>
<?php require __DIR__ . '/../partials/errors.php'; ?>

<h3>اعضا و وظایفشان</h3>
<ul>
<?php foreach ($members as $member): ?>
    <li>
        <?= e($member['first_name'] . ' ' . $member['last_name']) ?> (<?= $member['role'] === 'manager' ? 'مدیر' : 'عضو' ?>)
        <?php if ($canManage && $member['id'] !== $group['owner_user_id']): ?>
        <form method="post" action="index.php?page=group&action=remove&id=<?= (int) $group['id'] ?>" style="display: inline">
            <?php require __DIR__ . '/../partials/csrf.php'; ?>
            <input type="hidden" name="user_id" value="<?= (int) $member['id'] ?>">
            <button>حذف</button>
        </form>
        <?php endif; ?>

        <div>
            تعداد تسک: <?= $member['total'] ?> | انجام‌شده: <?= $member['done'] ?> | پیشرفت: <?= $member['percent'] ?>٪
        </div>
        <ul>
        <?php foreach ($member['tasks'] as $task): ?>
            <li><?= e($task['title']) ?> — <?= Task::STATUS_LABELS[$task['status']] ?></li>
        <?php endforeach; ?>
        </ul>
    </li>
<?php endforeach; ?>
</ul>
<?php if ($canManage): ?>
<form method="post" action="index.php?page=group&action=add&id=<?= (int) $group['id'] ?>">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <input type="email" name="email" placeholder="ایمیل عضو جدید" required>
    <button>افزودن عضو</button>
</form>
<?php endif; ?>

<?php if ($canManage): ?>
<p>کد دعوت: <strong dir="ltr"><?= e($group['invite_code'] ?? 'ندارد') ?></strong></p>
<form method="post" action="index.php?page=group&action=newCode&id=<?= (int) $group['id'] ?>">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <button>ساخت کد جدید</button>
</form>

<h3>درخواست‌های عضویت</h3>
<?php foreach ($requests as $request): ?>
    <p><?= e($request['first_name'] . ' ' . $request['last_name'] . ' — ' . $request['email']) ?></p>
    <?php foreach (['approve' => 'تأیید', 'reject' => 'رد'] as $action => $label): ?>
    <form method="post" action="index.php?page=group&action=<?= $action ?>&id=<?= (int) $group['id'] ?>" style="display: inline">
        <?php require __DIR__ . '/../partials/csrf.php'; ?>
        <input type="hidden" name="user_id" value="<?= (int) $request['id'] ?>">
        <button><?= $label ?></button>
    </form>
    <?php endforeach; ?>
<?php endforeach; ?>
<?php endif; ?>

<h3>هدف‌های گروه</h3>
<?php require __DIR__ . '/../goals/list.php'; ?>
<?php if ($canManage): ?>
<form method="post" action="index.php?page=goals&action=create">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <input type="hidden" name="group_id" value="<?= (int) $group['id'] ?>">
    <?php $goal = []; require __DIR__ . '/../goals/fields.php'; ?>
    <button>افزودن هدف گروهی</button>
</form>
<?php endif; ?>

<h3>تسک‌های بدون هدف</h3>
<?php require __DIR__ . '/../tasks/list.php'; ?>
<?php if ($canManage): ?>
<?php $goalId = null; $groupId = $group['id']; require __DIR__ . '/../tasks/create.php'; ?>
<?php endif; ?>

<?php if ($group['owner_user_id'] === Auth::id()): ?>
<form method="post" action="index.php?page=group&action=delete&id=<?= (int) $group['id'] ?>">
    <?php require __DIR__ . '/../partials/csrf.php'; ?>
    <button>حذف گروه با همه‌ی هدف‌ها و تسک‌ها</button>
</form>
<?php endif; ?>
