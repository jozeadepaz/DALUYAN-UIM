<?php

declare(strict_types=1);

namespace App\Controllers;

class Home extends BaseController
{
    /**
     * Public landing page — renders DALUYAN directory and leadership.
     * Logged-in users are redirected to their dashboard.
     */
    public function index(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $this->loadDaluyanDb();
        daluyan_session_start();

        if (daluyan_current_user() !== null) {
            return redirect()->to('/my-dashboard');
        }

        return view('pages/home');
    }

    /**
     * Council services page — requires authentication.
     */
    public function councilServices(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $this->loadDaluyanDb();
        daluyan_session_start();

        $user = daluyan_current_user();
        if ($user === null) {
            return redirect()->to('/login?next=council-services');
        }

        $csrfToken = htmlspecialchars((string) ($_SESSION['csrf'] ?? ''), ENT_QUOTES, 'UTF-8');

        return view('pages/council_services', ['csrfToken' => $csrfToken, 'user' => $user]);
    }

    /**
     * Mechanism tools redirect / landing — served by the existing mechanism-tools.html
     * This route primarily allows CI4 routing to reach it; the actual HTML is static.
     */
    public function mechanismTools(): string
    {
        return view('pages/mechanism_tools');
    }
}
