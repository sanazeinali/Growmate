<?php
// پنل ادمین (فقط کاربر is_admin)
class AdminController extends Controller
{
    private User $users;
    private Group $groups;

    public function __construct()
    {
        $this->requireLogin();
        $this->users = new User();
        $this->groups = new Group();

        if (!$this->users->find(Auth::id())['is_admin']) {
            $this->abort(403, 'دسترسی ندارید.');
        }
    }

    // صفحه‌ی اصلی این بخش
    public function index(): void
    {
        $this->show([]);
    }

    // حذف کاربر
    public function deleteUser(): void
    {
        $this->requirePost();
        $id = (int) $this->input('id');

        if ($id === Auth::id()) {
            $this->show(['نمی‌توانید حساب خودتان را حذف کنید.']);
        } elseif ($this->users->ownsGroup($id)) {
            $this->show(['این کاربر سازنده‌ی گروه است؛ اول گروه‌هایش را حذف کنید.']);
        } else {
            $this->users->deleteWithData($id);
            $this->redirect('admin');
        }
    }

    // حذف گروه
    public function deleteGroup(): void
    {
        $this->requirePost();
        $this->groups->delete((int) $this->input('id'));
        $this->redirect('admin');
    }

    // نمایش جزئیات
    private function show(array $errors): void
    {
        $this->view('admin/index', [
            'users'  => $this->users->allWithTaskStats(),
            'groups' => $this->groups->all(),
            'errors' => $errors,
        ]);
    }
}
