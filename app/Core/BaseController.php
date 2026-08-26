<?php
namespace App\Core;

use Psr\Http\Message\ResponseInterface as Response;

class BaseController
{
    protected function render(
        Response $response,
        string $view,
        array $data = [],
        string $layout = 'layouts/main.php'
    ): Response {
        $viewPath   = __DIR__ . '/../Views/' . $view;
        $layoutPath = __DIR__ . '/../Views/' . $layout;

        extract($data);

        ob_start();
        include $viewPath;
        $content = ob_get_clean();

        $autoCss = $this->autoLoadCss($view);
        $autoJs = $this->autoLoadJs($view);

        extract([
            'content' => $content, 
            'autoCss' => $autoCss,
            'autoJs' => $autoJs
        ]);

        ob_start();
        include $layoutPath;
        $html = ob_get_clean();

        $response->getBody()->write($html);
        return $response;
    }

    protected function redirect(Response $response, string $url): Response
    {
        return $response->withHeader('Location', $url)->withStatus(302);
    }

    protected function json(Response $response, $data, int $status = 200): Response
    {
        $payload = json_encode($data, JSON_UNESCAPED_UNICODE);
        $response->getBody()->write($payload);
        return $response->withHeader('Content-Type', 'application/json')->withStatus($status);
    }

    protected function autoLoadCss(string $view): array
    {
        $cssFiles = [];
        $publicPath = dirname(__DIR__, 2) . '/public';
        $viewDir = explode('/', $view)[0] ?? '';
        $baseName = pathinfo($view, PATHINFO_FILENAME);

        $possible = [
            "/css/{$baseName}.css",
            "/css/{$viewDir}.css"
        ];

        foreach ($possible as $path) {
            $full = $publicPath . $path;
            if (file_exists($full)) {
                $cssFiles[] = $path;
            }
        }

        return $cssFiles;
    }

    protected function autoLoadJs(string $view): array
    {
        $jsFiles = [];
        $publicPath = dirname(__DIR__, 2) . '/public';
        $viewDir = explode('/', $view)[0] ?? '';
        $baseName = pathinfo($view, PATHINFO_FILENAME);

        $possible = [
            "/js/{$baseName}.js",
            "/js/{$viewDir}.js"
        ];

        foreach ($possible as $path) {
            $full = $publicPath . $path;
            if (file_exists($full)) {
                $jsFiles[] = $path;
            }
        }

        return $jsFiles;
    }
}