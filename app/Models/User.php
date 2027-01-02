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

    // Kiểm tra số điện thoại đã được dùng chưa
    public static function phoneExists(string $phone): bool
    {
        $stmt = Database::get()->prepare('SELECT 1 FROM users WHERE phone = ? LIMIT 1');
        $stmt->bind_param('s', $phone);
        $stmt->execute();
        $exists = (bool) $stmt->get_result()->fetch_row();
        $stmt->close();
        return $exists;
    }

    // Tạo Member đang hoạt động; name để trống, bổ sung sau ở Profile
    public static function createMember(string $phone, string $email, string $password): void
    {
        $stmt = Database::get()->prepare(
            "INSERT INTO users (phone, email, password, role, is_active)
             VALUES (?, ?, ?, 'Member', 1)"
        );
        $stmt->bind_param('sss', $phone, $email, $password);
        $stmt->execute();
        $stmt->close();
    }
}
