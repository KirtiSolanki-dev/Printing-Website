<?php
namespace App\Controllers\Admin;

use App\Models\Admin;
use Core\Controller;

/**
 * Indu Printers - Admin Authentication Controller
 */
class AuthController extends Controller
{
    public function login(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!empty($_SESSION['admin_user'])) {
            $this->redirect(BASE_URL . '/index.php?url=admin/dashboard');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post = $this->getPost();
            $identifier = trim($post['username'] ?? '');
            $password = trim($post['password'] ?? '');

            if ($identifier === '' || $password === '') {
                $error = 'Please enter both username and password.';
            } else {
                try {
                    $adminModel = new Admin();
                    $admin = $adminModel->findByUsernameOrEmail($identifier);

                    if ($admin && password_verify($password, $admin['password_hash'])) {
                        session_regenerate_id(true);
                        $adminModel->recordLogin((int) $admin['id']);

                        $_SESSION['admin_user'] = [
                            'id' => (int) $admin['id'],
                            'name' => $admin['name'],
                            'username' => $admin['username'],
                            'email' => $admin['email'],
                            'role' => $admin['role'],
                        ];

                        $this->redirect(BASE_URL . '/index.php?url=admin/dashboard');
                    } else {
                        $error = 'Invalid credentials. Please check your username and password.';
                    }
                } catch (\Throwable $e) {
                    $error = 'Unable to connect to database. Please ensure MySQL is running.';
                }
            }
        }

        $this->view('admin/login', [
            'pageTitle' => 'Admin Login | Indu Printers',
            'error' => $error,
        ]);
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();

        $this->redirect(BASE_URL . '/index.php?url=admin/login');
    }
}
