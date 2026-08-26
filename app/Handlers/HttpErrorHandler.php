<?php

namespace App\Handlers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Exception\HttpNotFoundException;
use Slim\Exception\HttpMethodNotAllowedException;
use Slim\Exception\HttpForbiddenException;
use Slim\Exception\HttpBadRequestException;
use Slim\Exception\HttpUnauthorizedException;
use Slim\Psr7\Response as SlimResponse;
use Throwable;

class HttpErrorHandler
{
    /**
     * Handle HTTP errors and display appropriate error pages
     */
    public function __invoke(
        Request $request,
        Throwable $exception,
        bool $displayErrorDetails,
        bool $logErrors,
        bool $logErrorDetails
    ): Response {
        $response = new SlimResponse();
        $statusCode = 500;

        // Determine status code based on exception type
        if ($exception instanceof HttpNotFoundException) {
            $statusCode = 404;
        } elseif ($exception instanceof HttpMethodNotAllowedException) {
            $statusCode = 405;
        } elseif ($exception instanceof HttpForbiddenException) {
            $statusCode = 403;
        } elseif ($exception instanceof HttpUnauthorizedException) {
            $statusCode = 401;
        } elseif ($exception instanceof HttpBadRequestException) {
            $statusCode = 400;
        } elseif (method_exists($exception, 'getStatusCode')) {
            $statusCode = $exception->getStatusCode();
        }

        // Log the error if enabled
        if ($logErrors) {
            error_log(sprintf(
                "[%s] %s in %s:%d",
                date('Y-m-d H:i:s'),
                $exception->getMessage(),
                $exception->getFile(),
                $exception->getLine()
            ));
        }

        // Render appropriate error page
        $html = $this->renderErrorPage($statusCode, $exception, $displayErrorDetails);

        $response->getBody()->write($html);
        return $response->withStatus($statusCode)->withHeader('Content-Type', 'text/html');
    }

    /**
     * Render error page HTML
     */
    private function renderErrorPage(int $statusCode, Throwable $exception, bool $showDetails): string
    {
        $titles = [
            400 => 'Bad Request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Page Not Found',
            405 => 'Method Not Allowed',
            500 => 'Internal Server Error',
        ];

        $messages = [
            400 => 'De aanvraag kon niet worden begrepen door de server.',
            401 => 'Je moet ingelogd zijn om deze pagina te bekijken.',
            403 => 'Je hebt geen toegang tot deze pagina.',
            404 => 'De pagina die je zoekt bestaat niet.',
            405 => 'De gebruikte methode is niet toegestaan voor deze pagina.',
            500 => 'Er is iets misgegaan. We werken eraan om het op te lossen.',
        ];

        $title = $titles[$statusCode] ?? 'Error';
        $message = $messages[$statusCode] ?? 'Er is een fout opgetreden.';

        $emoji = [
            400 => '⚠️',
            401 => '🔒',
            403 => '🚫',
            404 => '🔍',
            405 => '❌',
            500 => '💥',
        ][$statusCode] ?? '⚠️';

        $debugInfo = '';
        if ($showDetails) {
            $debugInfo = '
                <div class="alert alert-error mt-6">
                    <div>
                        <h3 class="font-bold">Debug Informatie:</h3>
                        <p class="text-sm mt-2"><strong>Fout:</strong> ' . htmlspecialchars($exception->getMessage()) . '</p>
                        <p class="text-sm"><strong>Bestand:</strong> ' . htmlspecialchars($exception->getFile()) . '</p>
                        <p class="text-sm"><strong>Regel:</strong> ' . $exception->getLine() . '</p>
                        <details class="mt-2">
                            <summary class="cursor-pointer font-semibold">Stack Trace</summary>
                            <pre class="text-xs mt-2 overflow-auto bg-base-300 p-4 rounded">' . htmlspecialchars($exception->getTraceAsString()) . '</pre>
                        </details>
                    </div>
                </div>
            ';
        }

        return <<<HTML
<!DOCTYPE html>
<html lang="nl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$statusCode} - {$title}</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.19/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-base-200">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-2xl w-full">
            <div class="card bg-base-100 shadow-xl">
                <div class="card-body text-center">
                    <div class="text-8xl mb-4">{$emoji}</div>
                    <h1 class="text-6xl font-bold text-primary mb-2">{$statusCode}</h1>
                    <h2 class="text-3xl font-semibold mb-4">{$title}</h2>
                    <p class="text-lg text-base-content/70 mb-6">{$message}</p>
                    
                    <div class="flex gap-4 justify-center flex-wrap">
                        <a href="/" class="btn btn-primary gap-2">
                            <i class="fas fa-home"></i>
                            Ga naar Home
                        </a>
                        <button onclick="history.back()" class="btn btn-outline gap-2">
                            <i class="fas fa-arrow-left"></i>
                            Ga Terug
                        </button>
                    </div>

                    {$debugInfo}
                </div>
            </div>

            <div class="text-center mt-6 text-sm text-base-content/60">
                <p>Hulp nodig? <a href="/contact" class="link link-primary">Neem contact op</a></p>
            </div>
        </div>
    </div>
</body>
</html>
HTML;
    }
}