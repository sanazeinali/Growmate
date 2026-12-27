<?php
// تسک‌ها، تعیین مسئول و ماتریس اولویت
class TaskController extends Controller
{
    private Task $tasks;

    public function __construct()
    {
        $this->requireLogin();
        $this->tasks = new Task();
    }

    // صفحه‌ی اصلی این بخش
    public function index(): void
    {
        $this->showList([]);
    }

    // دسته‌بندی تسک‌ها بر اساس اهمیت و فوریت
    public function matrix(): void
    {
        // تسک‌های شخصی و سپرده‌شده‌ای که هنوز انجام نشده‌اند
        $tasks = array_merge($this->tasks->allPersonal(Auth::id()), $this->tasks->assignedTo(Auth::id()));
        $boxes = ['همین حالا انجام بده' => [], 'برنامه‌ریزی کن' => [], 'واگذار کن' => [], 'بعداً یا حذف' => []];

        foreach ($tasks as $task) {
            if ($task['status'] === 'done') {
                continue;
            }
            $important = $task['importance'] >= 3;
            $urgent = $task['urgency'] >= 3;
            $box = $important
                ? ($urgent ? 'همین حالا انجام بده' : 'برنامه‌ریزی کن')
                : ($urgent ? 'واگذار کن' : 'بعداً یا حذف');
            $boxes[$box][] = $task;
        }
        $this->view('tasks/matrix', ['boxes' => $boxes]);
    }

    // ساخت مورد جدید
    public function create(): void
    {
        $this->requirePost();
        $data = $this->taskInput();
        $data['goal_id'] = (int) $this->input('goal_id') ?: null;
        $data['parent_task_id'] = (int) $this->input('parent_task_id') ?: null;
        $groupId = (int) $this->input('group_id') ?: null;

        // گروهِ تسک از والد یا هدف گرفته می‌شود، نه از فرم
        if ($data['parent_task_id']) {
            $parent = $this->findOrFail($data['parent_task_id'], true);
            if ($parent['parent_task_id']) {
                $this->abort(400, 'زیرتسک فقط یک سطح دارد.');
            }
            $data['goal_id'] = $parent['goal_id'];
            $groupId = $parent['group_id'];
        } elseif ($data['goal_id']) {
            $goal = (new Goal())->find($data['goal_id']);
            if (!$goal || !$this->canManage($goal)) {
                $this->abort(404, 'هدف پیدا نشد.');
            }
            $groupId = $goal['group_id'];
        } elseif ($groupId && (new Group())->roleOf($groupId, Auth::id()) !== 'manager') {
            $this->abort(403, 'فقط مدیر گروه می‌تواند تسک بسازد.');
        }

        $errors = $this->validate($data);
        if ($errors) {
            $this->showList($errors);
            return;
        }
        $this->tasks->create(Auth::id(), $groupId, $data);
        $this->back($data['goal_id'], $groupId);
    }

    // سپردن تسک به یک عضو
    public function assign(): void
    {
        $this->requirePost();
        $task = $this->findOrFail($this->queryId(), true);
        $userId = (int) $this->input('user_id');

        if (!$task['group_id'] || !(new Group())->roleOf($task['group_id'], $userId)) {
            $this->abort(400, 'مسئول باید عضو همان گروه باشد.');
        }
        $this->tasks->assign($task['id'], $userId);
        $this->back($task['goal_id'], $task['group_id']);
    }

    // برداشتن مسئول
    public function unassign(): void
    {
        $this->requirePost();
        $task = $this->findOrFail($this->queryId(), true);
        $this->tasks->unassign($task['id'], (int) $this->input('user_id'));
        $this->back($task['goal_id'], $task['group_id']);
    }

    // ویرایش تسک
    public function edit(): void
    {
        $task = $this->findOrFail($this->queryId(), true);
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->taskInput();
            $errors = $this->validate($data);
            if (!$errors) {
                $this->tasks->update((int) $task['id'], $data);
                $this->back($task['goal_id'], $task['group_id']);
            }
        }
        $this->view('tasks/edit', ['task' => $task, 'errors' => $errors]);
    }

    // تغییر وضعیت تسک
    public function status(): void
    {
        $this->requirePost();
        $task = $this->findOrFail($this->queryId());
        // وضعیت را مدیر/صاحب یا مسئول تسک تغییر می‌دهد
        if (!$this->canManage($task) && !$this->tasks->isAssignee($task['id'], Auth::id())) {
            $this->abort(403, 'اجازه‌ی این کار را ندارید.');
        }
        $status = $this->input('status');

        if (!in_array($status, ['todo', 'doing', 'done'], true)) {
            $this->abort(400, 'وضعیت نامعتبر است.');
        }
        $this->tasks->setStatus((int) $task['id'], $status);
        $this->back($task['goal_id'], $task['group_id']);
    }

    // حذف
    public function delete(): void
    {
        $this->requirePost();
        $task = $this->findOrFail($this->queryId(), true);
        $this->tasks->delete((int) $task['id']); // زیرتسک‌ها هم حذف می‌شوند
        $this->back($task['goal_id'], $task['group_id']);
    }

    private function showList(array $errors): void
    {
        $this->view('tasks/index', [
            'tasks'    => $this->prepareTasks($this->tasks->allPersonal(Auth::id()), true),
            'assigned' => $this->prepareTasks($this->tasks->assignedTo(Auth::id()), false),
            'errors'   => $errors,
        ]);
    }

    private function back(?int $goalId, ?int $groupId): never
    {
        if ($goalId) {
            $this->redirect('goal&id=' . $goalId);
        }
        $this->redirect($groupId ? 'group&id=' . $groupId : 'tasks');
    }

    // پیدا کردن همراه با بررسی دسترسی
    private function findOrFail(int $id, bool $manage = false): array
    {
        $task = $this->tasks->find($id);
        if (!$task || !$this->canSee($task)) {
            $this->abort(404, 'تسک پیدا نشد.');
        }
        if ($manage && !$this->canManage($task)) {
            $this->abort(403, 'اجازه‌ی این کار را ندارید.');
        }
        return $task;
    }

    private function taskInput(): array
    {
        return [
            'title'       => $this->input('title'),
            'description' => $this->input('description'),
            'importance'  => (int) $this->input('importance'),
            'urgency'     => (int) $this->input('urgency'),
            'due_date'    => $this->dateInput('due_date'),
        ];
    }

    // بررسی درستی ورودی‌ها
    private function validate(array $data): array
    {
        $errors = [];
        if ($data['title'] === '' || mb_strlen($data['title']) > 200) {
            $errors[] = 'عنوان لازم است و حداکثر ۲۰۰ حرف باشد.';
        }
        foreach (['importance', 'urgency'] as $field) {
            if ($data[$field] < 1 || $data[$field] > 5) {
                $errors[] = 'اهمیت و فوریت باید از ۱ تا ۵ باشند.';
                break;
            }
        }
        if ($data['due_date'] === false) {
            $errors[] = 'تاریخ نادرست است.';
        }
        return $errors;
    }
}
