<?php

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);
        require BASE_PATH . "/views/layouts/app.php";
    }

    protected function redirect(string $path): void
    {
        header("Location: {$path}");
        exit;
    }
}

