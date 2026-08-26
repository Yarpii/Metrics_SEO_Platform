<?php
use Illuminate\Database\Capsule\Manager as Capsule;
use Slim\Factory\AppFactory;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;

require __DIR__ . '/vendor/autoload.php';

// 🔹 Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// 🔹 Verify APP_KEY is set
if (empty($_ENV['APP_KEY'])) {
    die('❌ APP_KEY is not set in .env file. Run: php bin/generate-key.php');
}

// 🔹 Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🔹 Setup Eloquent
$capsule = new Capsule;
$capsule->addConnection([
    'driver'    => $_ENV['DB_DRIVER'] ?? 'mysql',
    'host'      => $_ENV['DB_HOST'] ?? 'localhost',
    'database'  => $_ENV['DB_NAME'] ?? 'test',
    'username'  => $_ENV['DB_USER'] ?? 'root',
    'password'  => $_ENV['DB_PASS'] ?? '',
    'charset'   => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix'    => '',
]);
$capsule->setAsGlobal();
$capsule->bootEloquent();

// 🔹 Global helper for quick DB access
if (!function_exists('db')) {
    function db() {
        return Capsule::connection();
    }
}

// 🔹 Permission helper
if (!function_exists('can')) {
    function can(string $slug): bool {
        return \App\Helpers\AuthHelper::can($slug);
    }
}

// 🔹 Encryption helpers (using APP_KEY)
if (!function_exists('app_key')) {
    function app_key(): string {
        $key = $_ENV['APP_KEY'] ?? '';
        return str_starts_with($key, 'base64:') ? base64_decode(substr($key, 7)) : $key;
    }
}

if (!function_exists('encrypt')) {
    function encrypt(string $data): string {
        $key = app_key();
        $iv = random_bytes(16);
        $encrypted = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
        return base64_encode($iv . $encrypted);
    }
}

if (!function_exists('decrypt')) {
    function decrypt(string $data): string|false {
        $key = app_key();
        $data = base64_decode($data);
        $iv = substr($data, 0, 16);
        $encrypted = substr($data, 16);
        return openssl_decrypt($encrypted, 'AES-256-CBC', $key, 0, $iv);
    }
}

// 🔹 Flash message helpers
if (!function_exists('flash')) {
    function flash(string $key, ?string $message = null) {
        if ($message === null) {
            $msg = $_SESSION["flash_{$key}"] ?? null;
            unset($_SESSION["flash_{$key}"]);
            return $msg;
        }
        $_SESSION["flash_{$key}"] = $message;
    }
}

// 🔹 Old input helper (for form repopulation)
if (!function_exists('old')) {
    function old(string $key, $default = '') {
        return $_SESSION['old'][$key] ?? $default;
    }
}

// 🔹 CSRF token helpers (enhanced with APP_KEY)
if (!function_exists('csrf_token')) {
    function csrf_token(): string {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return hash_hmac('sha256', $_SESSION['csrf_token'], app_key());
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf(?string $token): bool {
        if (!isset($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        $expectedToken = hash_hmac('sha256', $_SESSION['csrf_token'], app_key());
        return hash_equals($expectedToken, $token);
    }
}

// 🔹 Auth helpers
if (!function_exists('auth')) {
    function auth(): ?\App\Models\User {
        return $_SESSION['user'] ?? null;
    }
}

if (!function_exists('user')) {
    function user(): ?\App\Models\User {
        return auth();
    }
}

// 🔹 URL helpers
if (!function_exists('url')) {
    function url(string $path = ''): string {
        $baseUrl = rtrim($_ENV['APP_URL'] ?? 'http://localhost', '/');
        return $baseUrl . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string {
        return url('assets/' . ltrim($path, '/'));
    }
}

// 🔹 Redirect helper
if (!function_exists('redirect')) {
    function redirect(string $url, int $status = 302): void {
        header("Location: $url", true, $status);
        exit;
    }
}

// 🔹 Validation helper
if (!function_exists('validate')) {
    function validate(array $data, array $rules): array {
        $errors = [];
        foreach ($rules as $field => $ruleSet) {
            $ruleArray = explode('|', $ruleSet);
            foreach ($ruleArray as $rule) {
                if ($rule === 'required' && empty($data[$field])) {
                    $errors[$field] = ucfirst($field) . ' is required';
                }
                if (str_starts_with($rule, 'min:')) {
                    $min = (int)substr($rule, 4);
                    if (strlen($data[$field] ?? '') < $min) {
                        $errors[$field] = ucfirst($field) . " must be at least $min characters";
                    }
                }
                if ($rule === 'email' && !filter_var($data[$field] ?? '', FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = ucfirst($field) . ' must be a valid email';
                }
            }
        }
        return $errors;
    }
}

// 🔹 Response helpers
if (!function_exists('json_response')) {
    function json_response($data, int $status = 200): void {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }
}

// 🔹 Environment helper
if (!function_exists('env')) {
    function env(string $key, $default = null) {
        return $_ENV[$key] ?? $default;
    }
}

// 🔹 Logging helper (simple file logging)
if (!function_exists('log_error')) {
    function log_error(string $message, array $context = []): void {
        $logFile = __DIR__ . '/storage/logs/app.log';
        $logDir = dirname($logFile);
        
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $timestamp = date('Y-m-d H:i:s');
        $contextStr = !empty($context) ? ' ' . json_encode($context) : '';
        $logMessage = "[$timestamp] $message$contextStr" . PHP_EOL;
        
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
}

// 🔹 Hash helper (for passwords)
if (!function_exists('hash_password')) {
    function hash_password(string $password): string {
        return password_hash($password, PASSWORD_BCRYPT);
    }
}

if (!function_exists('verify_password')) {
    function verify_password(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }
}

// 🔹 Only create Slim app in web context
if (php_sapi_name() !== 'cli') {
    $app = AppFactory::create();
    
    // Add Body Parsing Middleware
    $app->addBodyParsingMiddleware();
    
    // Add Routing Middleware
    $app->addRoutingMiddleware();
    
    // Add Error Middleware
    $app->addErrorMiddleware(
        (bool)($_ENV['APP_DEBUG'] ?? true), 
        true, 
        true
    );
    
    // Optional: Add Twig if you're using it
    // $twig = Twig::create(__DIR__ . '/views', ['cache' => false]);
    // $app->add(TwigMiddleware::create($app, $twig));
    
    (require __DIR__ . '/config/routes.php')($app);
}