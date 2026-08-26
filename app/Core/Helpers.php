<?php
namespace App\Core;

class Helpers
{
    public static function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    public static function asset(string $path): string
    {
        return "/{$path}?v=" . filemtime($_SERVER['DOCUMENT_ROOT'] . '/' . $path);
    }

    public static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
