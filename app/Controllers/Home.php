<?php

declare(strict_types=1);

namespace App\Controllers;

class Home extends BaseController
{
    /**
     * Public landing page — renders DALUYAN directory and leadership.
     * GuestFilter redirects signed-in users to their workspace.
     */
    public function index(): string
    {
        return view('pages/home');
    }

    /**
     * Council services page — requires authentication.
     */
    public function councilServices(): string
    {
        $this->loadDaluyanDb();
        daluyan_session_start();

        $user = daluyan_current_user();

        $csrfToken = htmlspecialchars((string) ($_SESSION['csrf'] ?? ''), ENT_QUOTES, 'UTF-8');

        return view('pages/council_services', ['csrfToken' => $csrfToken, 'user' => $user]);
    }

    /**
     * Mechanism tools redirect / landing — served by the existing mechanism-tools.html
     * This route primarily allows CI4 routing to reach it; the actual HTML is static.
     */
    public function mechanismTools(): string
    {
        $this->loadDaluyanDb();
        daluyan_session_start();
        $user = daluyan_current_user();

        $page = file_get_contents(ROOTPATH . 'mechanism-tools.html');
        if (!is_string($page)) {
            throw new \RuntimeException('Mechanism Tools page is unavailable.');
        }
        $page = str_replace('</body>', view('pages/fund_request_form', ['user' => $user]) . '</body>', $page);

        return $page;
    }
}
