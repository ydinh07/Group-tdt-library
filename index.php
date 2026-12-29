<?php
session_start();
require_once __DIR__ . '/configs/configs.php';

spl_autoload_register(function ($class) {
    foreach (['Core', 'Controllers', 'Models'] as $dir) {
        $file = BASE_PATH . "/app/$dir/$class.php";
        if (is_file($file)) { require_once $file; return; }
    }
});

(new Router())->dispatch();

?>  