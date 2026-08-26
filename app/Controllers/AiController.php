<?php
namespace App\Controllers;

use App\Core\BaseController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class AiController extends BaseController
{
    public function index(Request $request, Response $response): Response
    {
        return $this->render($response, 'ai/index.php', [
            'title' => 'AI Tools - Metrics Dynamics'
        ]);
    }

    public function generate(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $prompt = trim($data['prompt'] ?? '');

        if (empty($prompt)) {
            return $this->render($response, 'ai/index.php', [
                'title' => 'AI Tools - Metrics Dynamics',
                'error' => 'Please enter a prompt before generating content.'
            ]);
        }

        // 🔹 Placeholder AI generation (mock response)
        $generated = $this->mockAiResponse($prompt);

        return $this->render($response, 'ai/index.php', [
            'title' => 'AI Tools - Metrics Dynamics',
            'prompt' => $prompt,
            'generated' => $generated
        ]);
    }

    private function mockAiResponse(string $prompt): string
    {
        // Simuleert output – later vervangen door echte API call
        $templates = [
            "Interesting insight: %s might have a major impact on the digital landscape.",
            "Here's a concise explanation about %s suitable for business reports.",
            "Based on %s, the recommended strategy would be focusing on SEO and localization."
        ];

        $template = $templates[array_rand($templates)];
        return sprintf($template, htmlspecialchars($prompt));
    }
}
