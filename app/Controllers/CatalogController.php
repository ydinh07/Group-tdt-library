<?php
class CatalogController extends Controller
{
    public function index(): void
    {
        $this->requireRole('Member');

        // DỮ LIỆU MẪU: người làm US tìm sách thay bằng dữ liệu từ Model
        // [tên, thể loại, còn, tổng]
        $books = [
            ['The Secret Garden', 'Fiction', 3, 5],
            ['Pride and Prejudice', 'Romance', 1, 3],
            ['Atomic Habits', 'Self-Help', 2, 4],
            ['Dune', 'Science Fiction', 0, 2],
            ["Harry Potter and the Sorcerer's Stone", 'Fantasy', 4, 6],
            ['To Kill a Mockingbird', 'Classic', 2, 4],
            ['1984', 'Dystopian', 1, 3],
            ['How Much Is Youth Worth?', 'Self-Help', 1, 2],
        ];

        $this->layout('catalog/index', ['title' => 'Books', 'active' => '/catalog', 'books' => $books]);
    }
}
