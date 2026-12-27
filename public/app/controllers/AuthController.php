<?php
// ثبت‌نام، ورود، خروج و پروفایل
class AuthController extends Controller
{
    private const PASSWORD_PATTERN = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9]).{8,}$/';
    private User $users;

    public function __construct()
    {
        $this->users = new User();
    }

    // ثبت‌نام و ورود خودکار
    public function register(): void
    {
        $errors = [];
        $old = $this->profileInput();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $this->rawInput('password');
            $errors = array_merge(
                $this->validateProfile($old),
                $this->validatePassword($password, $this->rawInput('confirm_password'))
            );

            if (!$errors) {
                $id = $this->users->create($old['first_name'], $old['last_name'], $old['email'], $password);
                Auth::login($id);
                $this->redirect('dashboard');
            }
        }
        $this->view('auth/register', ['errors' => $errors, 'old' => $old]);
    }

    // بررسی ایمیل و رمز
    public function login(): void
    {
        $errors = [];
        $email = strtolower($this->input('email'));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $this->users->findByEmail($email);

            if ($user && password_verify($this->rawInput('password'), $user['password'])) {
                Auth::login((int) $user['id']);
                $this->redirect('dashboard');
            }
            $errors[] = 'ایمیل یا رمز عبور اشتباه است.';
        }
        $this->view('auth/login', ['errors' => $errors, 'email' => $email]);
    }

    // خروج
    public function logout(): void
    {
        $this->requirePost();
        Auth::logout();
        $this->redirect('login');
    }

    // ویرایش اطلاعات کاربر
    public function profile(): void
    {
        $this->requireLogin();
        $user = $this->users->find(Auth::id());
        $errors = [];
        $message = '';
        $old = $user;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->profileInput();
            $errors = $this->validateProfile($old, (int) $user['id']);
            $newPassword = $this->rawInput('password');
            $emailChanged = $old['email'] !== $user['email'];

            // برای تغییر ایمیل یا رمز، رمز فعلی لازم است
            if (($emailChanged || $newPassword !== '')
                && !password_verify($this->rawInput('current_password'), $user['password'])) {
                $errors[] = 'رمز عبور فعلی اشتباه است.';
            }
            if ($newPassword !== '') {
                $errors = array_merge($errors, $this->validatePassword($newPassword, $this->rawInput('confirm_password')));
            }

            if (!$errors) {
                $this->users->updateProfile((int) $user['id'], $old['first_name'], $old['last_name'], $old['email']);
                if ($newPassword !== '') {
                    $this->users->updatePassword((int) $user['id'], $newPassword);
                }
                $message = 'تغییرات ذخیره شد.';
            }
        }
        $this->view('auth/profile', ['errors' => $errors, 'old' => $old, 'message' => $message]);
    }

    private function profileInput(): array
    {
        return [
            'first_name' => $this->input('first_name'),
            'last_name'  => $this->input('last_name'),
            'email'      => strtolower($this->input('email')),
        ];
    }

    private function validateProfile(array $data, ?int $currentId = null): array
    {
        $errors = [];
        if ($data['first_name'] === '') {
            $errors[] = 'لطفاً نام خود را وارد کنید.';
        }
        if ($data['last_name'] === '') {
            $errors[] = 'لطفاً نام خانوادگی خود را وارد کنید.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'ایمیل وارد شده صحیح نیست.';
        } else {
            $other = $this->users->findByEmail($data['email']);
            if ($other && (int) $other['id'] !== $currentId) {
                $errors[] = 'این ایمیل قبلاً ثبت شده است.';
            }
        }
        return $errors;
    }

    private function validatePassword(string $password, string $confirm): array
    {
        $errors = [];
        if (!preg_match(self::PASSWORD_PATTERN, $password)) {
            $errors[] = 'رمز باید حداقل ۸ کاراکتر و شامل حرف بزرگ، حرف کوچک، عدد و علامت باشد.';
        }
        if ($password !== $confirm) {
            $errors[] = 'رمز عبور و تکرار آن یکسان نیستند.';
        }
        return $errors;
    }
}
