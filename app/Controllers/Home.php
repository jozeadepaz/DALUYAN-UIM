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

        // The page resolves the signed-in officer and its CSRF token itself, so
        // the controller does not look the same account up a second time.
        return view('pages/council_services');
    }
}
