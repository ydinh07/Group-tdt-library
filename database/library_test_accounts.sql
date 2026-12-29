-- =============================================================
-- TAI KHOAN THU (mat khau luu thuong theo yeu cau cua thay)
-- Chay SAU library_management_final_7tables.sql va library_initial_data.sql
-- Admin dau tien duoc nap o day (BR17), khong can man hinh dang ky.
-- =============================================================
USE library_management;

INSERT INTO users (user_id, name, email, phone, password, role, is_active) VALUES
(1, 'Quản trị viên',    'admin@eloria.local', '0900000001', 'Admin@123',  'Admin',  1),
(2, 'Nguyễn Văn An',    'an@eloria.local',    '0905000111', 'Member@123', 'Member', 1),
(3, 'Trần Thị Bình',    'binh@eloria.local',  '0905000222', 'Member@123', 'Member', 1),
(4, 'Lê Hoàng Cường',   'cuong@eloria.local', '0905000333', 'Member@123', 'Member', 0);
-- Tai khoan 4 bi vo hieu hoa de thu thong bao "tai khoan bi khoa".
