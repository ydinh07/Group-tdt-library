<?php
class AuthController extends Controller
{
    public function login(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $this->redirectForRole($_SESSION['role'] ?? 'Member');
        }

        $error = null;
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif ($password === '') {
                $error = 'Please enter your password.';
            } else {
                try {
                    $user = User::findByEmail($email);

                    if (!$user || (string) $user['password'] !== $password) {
                        $error = 'Email or password is incorrect.';
                    } elseif (!(bool) $user['is_active']) {
                        $error = 'Your account has been deactivated. Please contact an administrator.';
                    } else {
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = (int) $user['user_id'];
                        $_SESSION['name']    = $user['name'] ?: $user['phone'];
                        $_SESSION['email']   = $user['email'];
                        $_SESSION['role']    = $user['role'];
                        $this->redirectForRole($user['role']);
                    }
                } catch (Throwable $exception) {
                    error_log('Login failed: ' . $exception->getMessage());
                    $error = 'Unable to log in right now. Please try again later.';
                }
            }
        }

        // Thông báo đăng ký thành công, chỉ hiện một lần
        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['success']);

        $this->view('auth/login', ['error' => $error, 'email' => $email, 'success' => $success]);
    }

    // UC19: Khách tự đăng ký tài khoản Member
    public function register(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $this->redirectForRole($_SESSION['role'] ?? 'Member');
        }

        $errors = [];
        $phone = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $phone    = trim((string) ($_POST['phone'] ?? ''));
            $email    = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if (!preg_match('/^0[0-9]{9}$/', $phone)) {
                $errors['phone'] = 'Phone number must have 10 digits and start with 0.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
                $errors['email'] = 'Please enter a valid email address.';
            }
            if (mb_strlen($password) < 8 || mb_strlen($password) > 255) {
                $errors['password'] = 'Password must be 8 to 255 characters.';
            }

            if (!$errors) {
                try {
                    if (User::phoneExists($phone)) {
                        $errors['phone'] = 'This phone number is already registered.';
                    }
                    if (User::findByEmail($email)) {
                        $errors['email'] = 'This email is already registered.';
                    }
                    if (!$errors) {
                        // Không lấy role từ form: Model luôn lưu Member
                        User::createMember($phone, $email, $password);
                        $_SESSION['success'] = 'Account created. Please log in.';
                        $this->redirect('/auth/login');
                    }
                } catch (Throwable $exception) {
                    error_log('Register failed: ' . $exception->getMessage());
                    $errors['form'] = 'Unable to register right now. Please try again later.';
                }
            }
        }

        $this->view('auth/register', ['errors' => $errors, 'phone' => $phone, 'email' => $email]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->redirect('/auth/login');
    }

    private function redirectForRole(string $role): void
    {
        $this->redirect($role === 'Admin' ? '/admin/dashboard' : '/catalog');
    }
}
