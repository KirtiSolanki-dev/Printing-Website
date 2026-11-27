<?php
namespace App\Controllers\Admin;

use App\Models\Inquiry;
use Core\Controller;

/**
 * Indu Printers - Admin Dashboard Controller
 */
class DashboardController extends Controller
{
    private function checkAuth(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['admin_user'])) {
            $this->redirect(BASE_URL . '/index.php?url=admin/login');
        }
    }

    public function index(): void
    {
        $this->checkAuth();

        $inquiryModel = new Inquiry();
        $stats = $inquiryModel->getStats();
        $recentInquiries = $inquiryModel->getRecent(6);
        $serviceStats = $inquiryModel->getServiceStats(6);

        $this->view('admin/dashboard', [
            'pageTitle' => 'Admin Dashboard | Indu Printers',
            'currentAdminTab' => 'dashboard',
            'adminUser' => $_SESSION['admin_user'],
            'stats' => $stats,
            'recentInquiries' => $recentInquiries,
            'serviceStats' => $serviceStats,
        ]);
    }
}
