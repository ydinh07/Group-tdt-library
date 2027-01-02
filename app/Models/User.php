<?php
class User
{
    // Tìm tài khoản theo email để đăng nhập
    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT user_id, name, email, phone, password, role, is_active
             FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $user ?: null;
    }

    // Kiểm tra tài khoản còn hoạt động không
    public static function findById(int $userId): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT user_id, role, is_active FROM users WHERE user_id = ? LIMIT 1'
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $user ?: null;
    }
}
