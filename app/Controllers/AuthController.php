<?php
class AuthController extends Controller
{
    public function login(): void
    {
        if (!empty($_SESSION['user_id'])) {          // đã đăng nhập thì chuyển đi
            $this->redirectForRole($_SESSION['role'] ?? 'Member');
        }

        $error = null;
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Vui lòng nhập địa chỉ email hợp lệ.';
            } elseif ($password === '') {
                $error = 'Vui lòng nhập mật khẩu.';
            } else {
                try {
                    $user = User::findByEmail($email);

                    if (!$user || (string) $user['password'] !== $password) {
                        $error = 'Email hoặc mật khẩu không chính xác.';
                    } elseif (!(bool) $user['is_active']) {
                        $error = 'Tài khoản của bạn đã bị vô hiệu hóa. Vui lòng liên hệ quản trị viên.';
                    } else {
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = (int) $user['user_id'];
                        $_SESSION['name']    = $user['name'];
                        $_SESSION['email']   = $user['email'];
                        $_SESSION['role']    = $user['role'];
                        $this->redirectForRole($user['role']);
                    }
                } catch (Throwable $exception) {
                    error_log('Login failed: ' . $exception->getMessage());
                    $error = 'Hiện chưa thể đăng nhập. Vui lòng thử lại sau.';
                }
            }
        }

        $this->view('auth/login', ['error' => $error, 'email' => $email]);
    }

    public function logout(): void
    {
        $_SESSION = [];          // xóa toàn bộ dữ liệu phiên
        session_destroy();       // hủy phiên
        $this->redirect('/auth/login');
    }

    private function redirectForRole(string $role): void
    {
        $this->redirect($role === 'Admin' ? '/admin/dashboard' : '/member/account');
    }
}