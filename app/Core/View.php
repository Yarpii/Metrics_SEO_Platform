<?php
namespace App\Core;

class View
{
    public static function render(string $view, array $data = [], string $layout = 'layouts/main.php'): void
    {
        extract($data);
        $viewFile = __DIR__ . '/../Views/' . $view;
        $layoutFile = __DIR__ . '/../Views/' . $layout;

        ob_start();
        if (file_exists($viewFile)) include $viewFile;
        $content = ob_get_clean();

        include $layoutFile;
    }
}
