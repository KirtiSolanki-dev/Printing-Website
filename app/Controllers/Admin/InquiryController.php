<?php
namespace App\Controllers\Admin;

use App\Models\Inquiry;
use Core\Controller;

/**
 * Indu Printers - Admin Enquiries Management Controller
 */
class InquiryController extends Controller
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

        $statusFilter = isset($_GET['status']) ? trim($_GET['status']) : null;
        $searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';

        $inquiryModel = new Inquiry();
        $inquiries = $inquiryModel->getAll($statusFilter, $searchQuery);
        $stats = $inquiryModel->getStats();

        $this->view('admin/inquiries', [
            'pageTitle' => 'Enquiries Vault | Indu Printers Admin',
            'currentAdminTab' => 'inquiries',
            'adminUser' => $_SESSION['admin_user'],
            'inquiries' => $inquiries,
            'stats' => $stats,
            'currentFilter' => $statusFilter,
            'searchQuery' => $searchQuery,
        ]);
    }

    public function updateStatus(): void
    {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'POST method required.'], 405);
        }

        $post = $this->getPost();
        $id = isset($post['id']) ? (int) $post['id'] : 0;
        $status = trim($post['status'] ?? '');
        $notes = array_key_exists('admin_notes', $post) ? trim((string) $post['admin_notes']) : null;

        if ($id <= 0 || $status === '') {
            $this->json(['success' => false, 'message' => 'Invalid parameters provided.'], 400);
        }

        $inquiryModel = new Inquiry();
        $updated = $inquiryModel->updateStatus($id, $status, $notes);

        if ($updated) {
            $this->json(['success' => true, 'message' => "Enquiry #{$id} updated successfully."]);
        }

        $this->json(['success' => false, 'message' => 'Failed to update enquiry.'], 500);
    }

    public function delete(): void
    {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'POST method required.'], 405);
        }

        $post = $this->getPost();
        $id = isset($post['id']) ? (int) $post['id'] : 0;

        if ($id <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid enquiry ID.'], 400);
        }

        $inquiryModel = new Inquiry();
        $deleted = $inquiryModel->delete($id);

        if ($deleted) {
            $this->json(['success' => true, 'message' => "Enquiry #{$id} deleted successfully."]);
        }

        $this->json(['success' => false, 'message' => 'Failed to delete enquiry.'], 500);
    }
}
