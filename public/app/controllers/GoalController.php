<?php
// ساخت، نمایش، ویرایش و حذف هدف
class GoalController extends Controller
{
    private Goal $goals;

    public function __construct()
    {
        $this->requireLogin();
        $this->goals = new Goal();
    }

    // صفحه‌ی اصلی این بخش
    public function index(): void
    {
        $this->showList([]);
    }

    // تایم‌لاین هدف‌های شخصی و گروهی
    public function timeline(): void
    {
        $goals = array_merge($this->goals->allPersonal(Auth::id()), $this->goals->allFromGroups(Auth::id()));
        $dated = [];
        $undated = [];

        foreach ($goals as $goal) {
            // اگر فقط یک تاریخ داشته باشد، یک‌روزه حساب می‌شود
            $goal['from'] = $goal['start_date'] ?? $goal['end_date'];
            $goal['to'] = $goal['end_date'] ?? $goal['start_date'];
            if ($goal['from'] === null) {
                $undated[] = $goal;
            } else {
                $dated[] = $goal;
            }
        }
        usort($dated, fn ($a, $b) => strcmp($a['from'], $b['from']));

        if ($dated) {
            // جای هر نوار به صورت درصدی از کل بازه
            $first = strtotime($dated[0]['from']);
            $last = max(array_map(fn ($g) => strtotime($g['to']), $dated));
            $total = ($last - $first) / 86400 + 1;

            foreach ($dated as &$goal) {
                $goal['offset'] = round((strtotime($goal['from']) - $first) / 86400 / $total * 100, 2);
                $goal['width'] = round(((strtotime($goal['to']) - strtotime($goal['from'])) / 86400 + 1) / $total * 100, 2);
            }
            unset($goal);
        }
        $this->view('goals/timeline', ['dated' => $dated, 'undated' => $undated]);
    }

    // ساخت مورد جدید
    public function create(): void
    {
        $this->requirePost();
        $data = $this->goalInput();
        $groupId = (int) $this->input('group_id') ?: null;
        if ($groupId && (new Group())->roleOf($groupId, Auth::id()) !== 'manager') {
            $this->abort(403, 'فقط مدیر گروه می‌تواند هدف بسازد.');
        }
        $errors = $this->validate($data);

        if ($errors) {
            $this->showList($errors);
            return;
        }
        $id = $this->goals->create(Auth::id(), $groupId, $data);
        $this->redirect('goal&id=' . $id);
    }

    // نمایش جزئیات
    public function show(): void
    {
        $this->showGoal($this->findOrFail(), []);
    }

    // ذخیره‌ی تغییرات
    public function update(): void
    {
        $this->requirePost();
        $goal = $this->findOrFail(true);
        $data = $this->goalInput();
        $data['status'] = $this->input('status') === 'done' ? 'done' : 'active';
        $errors = $this->validate($data);

        if ($errors) {
            $this->showGoal($goal, $errors);
            return;
        }
        $this->goals->update((int) $goal['id'], $data);
        $this->redirect('goal&id=' . $goal['id']);
    }

    // حذف
    public function delete(): void
    {
        $this->requirePost();
        $goal = $this->findOrFail(true);
        $this->goals->delete((int) $goal['id']); // تسک‌هایش هم حذف می‌شوند
        $this->redirect($goal['group_id'] ? 'group&id=' . $goal['group_id'] : 'goals');
    }

    private function showList(array $errors): void
    {
        $this->view('goals/index', [
            'goals'      => $this->goals->allPersonal(Auth::id()),
            'groupGoals' => $this->goals->allFromGroups(Auth::id()),
            'errors'     => $errors,
        ]);
    }

    private function showGoal(array $goal, array $errors): void
    {
        $this->view('goals/show', [
            'goal'      => $goal,
            'tasks'     => $this->prepareTasks((new Task())->allForGoal($goal['id']), $this->canManage($goal)),
            'canManage' => $this->canManage($goal),
            'members'   => $goal['group_id'] ? (new Group())->members($goal['group_id']) : [],
            'errors'    => $errors,
        ]);
    }

    // پیدا کردن همراه با بررسی دسترسی
    private function findOrFail(bool $manage = false): array
    {
        $goal = $this->goals->findWithProgress($this->queryId());
        if (!$goal || !$this->canSee($goal)) {
            $this->abort(404, 'هدف پیدا نشد.');
        }
        if ($manage && !$this->canManage($goal)) {
            $this->abort(403, 'اجازه‌ی این کار را ندارید.');
        }
        return $goal;
    }

    private function goalInput(): array
    {
        return [
            'title'       => $this->input('title'),
            'description' => $this->input('description'),
            'start_date'  => $this->dateInput('start_date'),
            'end_date'    => $this->dateInput('end_date'),
        ];
    }

    // بررسی درستی ورودی‌ها
    private function validate(array $data): array
    {
        $errors = [];
        if ($data['title'] === '' || mb_strlen($data['title']) > 200) {
            $errors[] = 'عنوان لازم است و حداکثر ۲۰۰ حرف باشد.';
        }
        if ($data['start_date'] === false || $data['end_date'] === false) {
            $errors[] = 'تاریخ نادرست است.';
        } elseif ($data['start_date'] && $data['end_date'] && $data['end_date'] < $data['start_date']) {
            $errors[] = 'تاریخ پایان نباید قبل از تاریخ شروع باشد.';
        }
        return $errors;
    }
}
