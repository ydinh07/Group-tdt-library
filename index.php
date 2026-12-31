<!-- entry point -->
<?php
session_start();
require_once __DIR__ . '/configs/configs.php';

// giúp tự nạp & tìm file chứa class khi chương trình cần sử dụng class đó.
// Chỉ áp dụng cho file trực tiếp folder
spl_autoload_register(function ($class) {
    foreach (['Core', 'Controllers', 'Models'] as $dir) {
        $file = BASE_PATH . "/app/$dir/$class.php";
        // Nếu tồn tại file
        if (is_file($file)) { 
            require_once $file; 
            return; 
            }
    }
});

(new Router())->dispatch();

?>  