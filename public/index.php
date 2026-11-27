<?php
/**
 * Indu Printers - Front Controller & Central Router
 */

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('VIEW_PATH', APP_PATH . '/Views');

$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if (str_ends_with($scriptDir, '/public') && !str_starts_with($_SERVER['REQUEST_URI'] ?? '', $scriptDir)) {
    $scriptDir = substr($scriptDir, 0, -7);
}
define('BASE_URL', $scriptDir);

// Load .env variables if present
$envFile = ROOT_PATH . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value, " \t\n\r\0\x0B\"'");
        $_ENV[$key] = $value;
    }
}

// PSR-4 Style Autoloader
spl_autoload_register(function (string $class): void {
    if (strpos($class, 'Core\\') === 0) {
        $relativeClass = substr($class, 5);
        $file = ROOT_PATH . '/core/' . str_replace('\\', '/', $relativeClass) . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }

    if (strpos($class, 'App\\') === 0) {
        $relativeClass = substr($class, 4);
        $file = ROOT_PATH . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\InquiryController;
use App\Controllers\ContactController;
use App\Controllers\PageController;
use Core\Router;

$router = new Router();

// Admin Routes
$router->add('admin', AuthController::class, 'login', 'GET');
$router->add('admin/login', AuthController::class, 'login', 'ANY');
$router->add('admin/logout', AuthController::class, 'logout', 'GET');
$router->add('admin/dashboard', DashboardController::class, 'index', 'GET');
$router->add('admin/inquiries', InquiryController::class, 'index', 'GET');
$router->add('admin/inquiries/update-status', InquiryController::class, 'updateStatus', 'POST');
$router->add('admin/inquiries/delete', InquiryController::class, 'delete', 'POST');

// Public Page Routes (clean URLs + legacy .html/.php URLs)
$router->add('', PageController::class, 'home', 'GET');
$router->add('index.html', PageController::class, 'home', 'GET');
$router->add('home', PageController::class, 'home', 'GET');

$router->add('about', PageController::class, 'about', 'GET');
$router->add('about.html', PageController::class, 'about', 'GET');

$router->add('why-indu-printers', PageController::class, 'whyInduPrinters', 'GET');
$router->add('why-indu-printers.html', PageController::class, 'whyInduPrinters', 'GET');

$router->add('services', PageController::class, 'services', 'GET');
$router->add('services.html', PageController::class, 'services', 'GET');

$router->add('portfolio', PageController::class, 'portfolio', 'GET');
$router->add('portfolio.html', PageController::class, 'portfolio', 'GET');

$router->add('contact', PageController::class, 'contact', 'GET');
$router->add('contact.php', PageController::class, 'contact', 'GET');
$router->add('contact/submit', ContactController::class, 'submit', 'POST');
$router->add('contact.php', ContactController::class, 'submit', 'POST');

$router->add('privacy-policy', PageController::class, 'privacyPolicy', 'GET');
$router->add('privacy-policy.html', PageController::class, 'privacyPolicy', 'GET');

$router->add('terms-and-conditions', PageController::class, 'termsAndConditions', 'GET');
$router->add('terms-and-conditions.html', PageController::class, 'termsAndConditions', 'GET');

$url = $_GET['url'] ?? '';
if (empty($url) && isset($_SERVER['PATH_INFO'])) {
    $url = $_SERVER['PATH_INFO'];
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$router->dispatch($url, $method);
