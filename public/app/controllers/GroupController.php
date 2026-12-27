<?php
// مدیریت گروه و عضویت
class GroupController extends Controller
{
    private Group $groups;

    public function __construct()
    {
        $this->requireLogin();
        $this->groups = new Group();
    }

    // صفحه‌ی اصلی این بخش
    public function index(): void
    {
        $this->showList([]);
    }

    // ساخت مورد جدید
    public function create(): void
    {
        $this->requirePost();
        $name = $this->input('name');

        if ($name === '' || mb_strlen($name) > 100) {
            $this->showList(['نام گروه لازم است و حداکثر ۱۰۰ حرف باشد.']);
            return;
        }
        $this->redirect('group&id=' . $this->groups->create(Auth::id(), $name));
    }

    // نمایش جزئیات
    public function show(): void
    {
        $this->showGroup($this->findOrFail(), []);
    }

    // وظایف و درصد پیشرفت هر عضو (همه‌ی اعضا می‌بینند)
    public function progress(): void
    {
        $group = $this->findOrFail();

        $tasksByUser = [];
        foreach ((new Task())->assignmentsForGroup($group['id']) as $task) {
            $tasksByUser[$task['user_id']][] = $task;
        }

        $members = $this->groups->members($group['id']);
        foreach ($members as &$member) {
            $member['tasks'] = $tasksByUser[$member['id']] ?? [];
            $member['total'] = count($member['tasks']);
            $member['done'] = count(array_filter($member['tasks'], fn ($t) => $t['status'] === 'done'));
            $member['percent'] = $member['total'] ? (int) round($member['done'] * 100 / $member['total']) : 0;
        }
        unset($member);

        $this->view('groups/progress', ['group' => $group, 'members' => $members]);
    }

    // افزودن عضو با ایمیل
    public function addMember(): void
    {
        $this->requirePost();
        $group = $this->findOrFail(true);
        $user = (new User())->findByEmail(strtolower($this->input('email')));

        if (!$user) {
            $this->showGroup($group, ['کاربری با این ایمیل ثبت‌نام نکرده است.']);
            return;
        }
        if ($this->groups->roleOf($group['id'], $user['id'])) {
            $this->showGroup($group, ['این کاربر عضو گروه است.']);
            return;
        }
        $this->groups->addMember($group['id'], $user['id']);
        $this->groups->deleteRequest($group['id'], $user['id']);
        $this->redirect('group&id=' . $group['id']);
    }

    // ارسال درخواست با کد دعوت
    public function join(): void
    {
        $this->requirePost();
        $group = $this->groups->findByCode(strtoupper($this->input('code')));

        if (!$group) {
            $this->showList(['کد دعوت درست نیست.']);
        } elseif ($this->groups->roleOf($group['id'], Auth::id())) {
            $this->showList(['شما عضو این گروه هستید.']);
        } else {
            $this->groups->requestJoin($group['id'], Auth::id());
            $this->showList([], 'درخواست شما برای مدیر گروه فرستاده شد.');
        }
    }

    // تأیید درخواست
    public function approve(): void
    {
        $this->requirePost();
        $group = $this->findOrFail(true);
        $userId = (int) $this->input('user_id');

        // فقط کسی که واقعاً درخواست داده اضافه می‌شود
        if ($this->groups->hasRequest($group['id'], $userId)) {
            $this->groups->addMember($group['id'], $userId);
            $this->groups->deleteRequest($group['id'], $userId);
        }
        $this->redirect('group&id=' . $group['id']);
    }

    // رد درخواست
    public function reject(): void
    {
        $this->requirePost();
        $group = $this->findOrFail(true);
        $this->groups->deleteRequest($group['id'], (int) $this->input('user_id'));
        $this->redirect('group&id=' . $group['id']);
    }

    // کد قبلی باطل و کد تازه ساخته می‌شود
    public function newCode(): void
    {
        $this->requirePost();
        $group = $this->findOrFail(true);
        $this->groups->newInviteCode($group['id']);
        $this->redirect('group&id=' . $group['id']);
    }

    // حذف عضو
    public function removeMember(): void
    {
        $this->requirePost();
        $group = $this->findOrFail(true);
        $userId = (int) $this->input('user_id');

        if ($userId === $group['owner_user_id']) {
            $this->abort(400, 'سازنده‌ی گروه حذف نمی‌شود.');
        }
        $this->groups->removeMember($group['id'], $userId);
        $this->redirect('group&id=' . $group['id']);
    }

    // حذف
    public function delete(): void
    {
        $this->requirePost();
        $group = $this->findOrFail(true);
        if ($group['owner_user_id'] !== Auth::id()) {
            $this->abort(403, 'فقط سازنده‌ی گروه می‌تواند آن را حذف کند.');
        }
        $this->groups->delete($group['id']);
        $this->redirect('groups');
    }

    private function showList(array $errors, string $message = ''): void
    {
        $this->view('groups/index', ['groups' => $this->groups->allForUser(Auth::id()), 'errors' => $errors, 'message' => $message]);
    }

    private function showGroup(array $group, array $errors): void
    {
        $canManage = $this->groups->roleOf($group['id'], Auth::id()) === 'manager';

        $this->view('groups/show', [
            'group'     => $group,
            'members'   => $this->groups->members($group['id']),
            'goals'     => (new Goal())->allForGroup($group['id']),
            // تسک‌های هدف‌دار داخل صفحه‌ی هدف هستند
            'tasks'     => $this->prepareTasks(
                array_filter((new Task())->allForGroup($group['id']), fn ($t) => $t['goal_id'] === null),
                $canManage
            ),
            'canManage' => $canManage,
            'requests'  => $canManage ? $this->groups->joinRequests($group['id']) : [],
            'errors'    => $errors,
        ]);
    }

    // پیدا کردن همراه با بررسی دسترسی
    private function findOrFail(bool $manage = false): array
    {
        $group = $this->groups->find($this->queryId());
        $role = $group ? $this->groups->roleOf($group['id'], Auth::id()) : null;

        if (!$role) {
            $this->abort(404, 'گروه پیدا نشد.');
        }
        if ($manage && $role !== 'manager') {
            $this->abort(403, 'فقط مدیر گروه اجازه دارد.');
        }
        return $group;
    }
}
