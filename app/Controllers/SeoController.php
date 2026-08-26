<?php
namespace App\Controllers;

use App\Core\BaseController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class SeoController extends BaseController
{
    /**
     * 🔹 Hoofd SEO indexpagina (/seo)
     */
    public function index(Request $request, Response $response): Response
    {
        return $this->render($response, 'seo/index.php', [
            'title' => 'SEO Tools - Metrics Dynamics'
        ]);
    }

    /**
     * 🔹 Dynamisch laden van SEO categorieën en tools
     * Werkt voor:
     *   /seo/{category}
     *   /seo/{category}/{tool}
     */
    public function section(Request $request, Response $response, array $args = []): Response
    {
        $uri = trim($request->getUri()->getPath(), '/');
        $parts = explode('/', $uri);

        $category = $parts[1] ?? null;
        $tool = $parts[2] ?? null;

        if (!$category) {
            return $response->withHeader('Location', '/seo')->withStatus(302);
        }

        // Bouw pad naar view
        $viewPath = 'seo/' . $category . '/index.php';
        if ($tool) {
            $viewPath = 'seo/' . $category . '/' . $tool . '.php';
        }

        // Let render() handle the file existence check
        return $this->render($response, $viewPath, [
            'title' => 'SEO Tools - Metrics Dynamics',
            'category' => ucfirst(str_replace('-', ' ', $category)),
            'tool' => $tool ? ucfirst(str_replace('-', ' ', $tool)) : null
        ]);
    }

    /**
     * 🔹 Dummy SEO analyzer voorbeeld (form handler)
     */
    public function analyze(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $url = trim($data['url'] ?? '');

        if (empty($url)) {
            return $this->render($response, 'seo/index.php', [
                'title' => 'SEO Tools - Metrics Dynamics',
                'error' => 'Please enter a valid URL.'
            ]);
        }

        // Simulated / placeholder data
        $results = [
            'title' => 'Example Title from ' . $url,
            'meta_description' => 'This is a sample meta description extracted from the analyzed URL.',
            'h1' => 'Main Headline Detected',
            'word_count' => rand(500, 1800),
            'load_time' => rand(1, 4) . 's'
        ];

        return $this->render($response, 'seo/index.php', [
            'title' => 'SEO Tools - Metrics Dynamics',
            'results' => $results,
            'url' => $url
        ]);
    }
}
