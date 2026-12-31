<?php
class Database
{
    // Lưu kết nối đã mở, để mở một lần rồi dùng lại
    private static ?mysqli $conn = null;
    public static function get(): mysqli
    {
        // Khi chưa kết nối thì mới thực hiện kết  nối
        if (self::$conn === null) {
            // Có lỗi SQL thì báo ngay, không im lặng
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            self::$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

            // Để chữ tiếng Việt không bị lỗi font
            self::$conn->set_charset('utf8mb4');
        }
        return self::$conn;
    }
}