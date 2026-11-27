<?php
namespace App\Controllers;

use App\Models\Inquiry;
use Core\Controller;

/**
 * Indu Printers - Contact Form Submission Controller
 */
class ContactController extends Controller
{
    public function submit(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Method Not Allowed';
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $service = trim($_POST['service'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (!preg_match('/^[A-Za-z ]{3,50}$/', $name)) {
            http_response_code(422);
            echo 'Invalid Name';
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(422);
            echo 'Invalid Email Address';
            return;
        }

        if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
            http_response_code(422);
            echo 'Invalid Phone Number';
            return;
        }

        if ($service === '' || $message === '') {
            http_response_code(422);
            echo 'Please fill in all required fields';
            return;
        }

        try {
            $inquiryModel = new Inquiry();
            $inquiryModel->create([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'service' => $service,
                'message' => $message,
            ]);

            echo 'success';
        } catch (\Throwable $e) {
            http_response_code(500);
            echo 'Database Error';
        }
    }
}
