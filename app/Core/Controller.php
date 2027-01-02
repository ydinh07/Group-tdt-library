<?php
class Controller
{
    // Trang không dùng khung chung (vd: đăng nhập)
    protected function view(string $path, array $data = []): void
    {
        extract($data);
        require BASE_PATH . "/app/Views/$path.php";
    }

    // Trang dùng khung chung: header + nội dung + footer
    protected function layout(string $path, array $data = []): void
    {
        $data['role'] = $_SESSION['role'] ?? '';
        $data['userName'] = $_SESSION['name'] ?? '';
        extract($data);
        // Member dùng thanh menu ngang, Admin dùng sidebar
        $prefix = $role === 'Member' ? 'member_' : '';
        require BASE_PATH . '/app/Views/layouts/' . $prefix . 'header.php';
        require BASE_PATH . "/app/Views/$path.php";
        require BASE_PATH . '/app/Views/layouts/' . $prefix . 'footer.php';
    }

    // Chặn người chưa đăng nhập hoặc sai vai trò
    protected function requireRole(string $role): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/auth/login');
        }
        // BR12: tài khoản bị khóa thì kết thúc phiên ở request kế tiếp
        $user = User::findById((int) $_SESSION['user_id']);
        if (!$user || !$user['is_active']) {
            $_SESSION = [];
            session_destroy();
            $this->redirect('/auth/login');
        }
        if (($_SESSION['role'] ?? '') !== $role) {
            http_response_code(403);
            exit('403 - Access denied');
        }
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . BASE_URL . $url);
        exit;
    }
}
