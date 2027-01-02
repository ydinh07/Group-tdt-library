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

        $this->view('auth/login', ['error' => $error, 'email' => $email]);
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
