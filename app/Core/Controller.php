<?php
class Controller
{
    protected function view(string $path, array $data = []): void
    {
        extract($data);                              // biến thành $error, $name...
        require BASE_PATH . "/app/Views/$path.php";
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . BASE_URL . $url);
        exit;
    }
}

?>
