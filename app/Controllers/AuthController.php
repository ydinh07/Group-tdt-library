<?php
require_once __DIR__ . '/../Models/User.php';

class AuthController extends Controller
{
    public function login(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $this->redirectForRole($_SESSION['role'] ?? 'Member');
        }

        $error = null;
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $token = (string) ($_POST['csrf_token'] ?? '');

            if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
                $error = 'Phiên đăng nhập đã hết hạn. Vui lòng thử lại.';
            } elseif ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Vui lòng nhập địa chỉ email hợp lệ.';
            } elseif ($password === '') {
                $error = 'Vui lòng nhập mật khẩu.';
            } else {
                try {
                    // Gọi Model để lấy user, Controller không viết SQL
                    $user = User::findByEmail($email);

                    if (!$user || (string) $user['password'] !== $password) {
                        $error = 'Email hoặc mật khẩu không chính xác.';
                    } elseif (!(bool) $user['is_active']) {
                        $error = 'Tài khoản của bạn đã bị vô hiệu hóa. Vui lòng liên hệ quản trị viên.';
                    } else {
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = (int) $user['user_id'];
                        $_SESSION['name'] = $user['name'];
                        $_SESSION['email'] = $user['email'];
                        $_SESSION['role'] = $user['role'];
                        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                        $this->redirectForRole($user['role']);
                    }
                } catch (Throwable $exception) {
                    error_log('Login failed: ' . $exception->getMessage());
                    $error = 'Hiện chưa thể đăng nhập. Vui lòng thử lại sau.';
                }
            }
        }

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $this->view('auth/login', ['error' => $error, 'email' => $email]);
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST'
            || !hash_equals($_SESSION['csrf_token'] ?? '', (string) ($_POST['csrf_token'] ?? ''))) {
            http_response_code(400);
            echo 'Yêu cầu không hợp lệ.';
            return;
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        $this->redirect('/auth/login');
    }

    private function redirectForRole(string $role): void
    {
        $this->redirect($role === 'Admin' ? '/admin/dashboard' : '/member/account');
    }
}