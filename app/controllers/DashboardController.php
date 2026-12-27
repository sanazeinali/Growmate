<?php
// خلاصه‌ی تسک‌ها و پیشرفت کاربر
class DashboardController extends Controller
{
    // صفحه‌ی اصلی این بخش
    public function index(): void
    {
        $this->requireLogin();
        $tasks = new Task();
        $all = array_merge($tasks->allPersonal(Auth::id()), $tasks->assignedTo(Auth::id()));

        $counts = ['todo' => 0, 'doing' => 0, 'done' => 0];
        foreach ($all as $task) {
            $counts[$task['status']]++;
        }
        $this->view('dashboard', [
            'user'   => (new User())->find(Auth::id()),
            'counts' => $counts,
            'goals'  => (new Goal())->allPersonal(Auth::id()),
            'groupGoals' => (new Goal())->allFromGroups(Auth::id()),
        ]);
    }
}
