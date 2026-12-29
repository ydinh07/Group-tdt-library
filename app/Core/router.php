<?php
class Router
{
    public function dispatch(): void
    {
        $parts = explode('/', trim($_GET['url'] ?? 'auth/login', '/'));
        $class  = ucfirst($parts[0]) . 'Controller';
        $method = $parts[1] ?? 'index';
        $params = array_slice($parts, 2);

        if (!preg_match('/^[A-Za-z]+$/', $parts[0])
            || !class_exists($class) || !method_exists($class, $method)) {
            http_response_code(404);
            echo '404 - Không tìm thấy trang';
            return;
        }
        (new $class())->$method(...$params);
    }
}

?>