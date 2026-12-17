<?php
require_once BASE_PATH . '/core/Controller.php';

class HomeController extends Controller {

    /**
     * Public landing page for guests.
     *
     * Signed-in staff skip the marketing page and go straight to the dashboard.
     * This view is intentionally self-contained and does not query the database,
     * so the landing page still renders even if the database is unavailable.
     */
    public function index() {
        if ($this->isLoggedIn()) {
            $this->redirect('/dashboard');
        }

        $this->view('landing/index', [
            'page_title' => 'Restaurant Point of Sale'
        ]);
    }
}
