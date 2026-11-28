<?php
namespace App\Controllers;

use App\Models\Service;
use Core\Controller;

/**
 * Indu Printers - Public Pages Controller
 */
class PageController extends Controller
{
    /**
     * Load active services from the database, falling back to an empty list
     * if the database is temporarily unavailable.
     */
    private function loadServices(): array
    {
        try {
            $serviceModel = new Service();
            return $serviceModel->getActive();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function home(): void
    {
        $projectsFile = ROOT_PATH . '/config/projects.php';
        $recentProjects = file_exists($projectsFile) ? require $projectsFile : [];

        $this->view('pages/home', [
            'pageTitle' => 'Home | Indu Printers',
            'pageCss' => 'css/index.css?v=10',
            'activePage' => 'home',
            'loadRemixIcon' => true,
            'showPreloader' => true,
            'services' => $this->loadServices(),
            'recentProjects' => $recentProjects,
        ]);
    }

    public function about(): void
    {
        $this->view('pages/about', [
            'pageTitle' => 'About Us | Indu Printers',
            'pageCss' => 'css/about.css?v=10',
            'activePage' => 'about',
        ]);
    }

    public function whyInduPrinters(): void
    {
        $this->view('pages/why-indu-printers', [
            'pageTitle' => 'Why Indu Printers | Indu Printers',
            'pageCss' => 'css/why-indu-printers.css?v=11',
            'activePage' => 'why-indu-printers',
        ]);
    }

    public function services(): void
    {
        $this->view('pages/services', [
            'pageTitle' => 'Services | Indu Printers',
            'pageCss' => 'css/services.css?v=10',
            'activePage' => 'services',
            'services' => $this->loadServices(),
        ]);
    }

    public function portfolio(): void
    {
        $this->view('pages/portfolio', [
            'pageTitle' => 'Portfolio | Indu Printers',
            'pageCss' => 'css/portfolio.css?v=12',
            'activePage' => 'portfolio',
        ]);
    }

    public function contact(): void
    {
        $this->view('pages/contact', [
            'pageTitle' => 'Contact Us | Indu Printers',
            'pageCss' => 'css/contact.css?v=10',
            'activePage' => 'contact',
            'extraJs' => ['js/contact.js'],
            'preconnectMaps' => true,
            'services' => $this->loadServices(),
        ]);
    }

    public function privacyPolicy(): void
    {
        $this->view('pages/privacy-policy', [
            'pageTitle' => 'Privacy Policy | Indu Printers',
            'pageCss' => 'css/legal.css?v=10',
            'activePage' => '',
        ]);
    }

    public function termsAndConditions(): void
    {
        $this->view('pages/terms-and-conditions', [
            'pageTitle' => 'Terms & Conditions | Indu Printers',
            'pageCss' => 'css/legal.css?v=10',
            'activePage' => '',
        ]);
    }
}
