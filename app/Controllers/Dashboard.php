<?php

declare(strict_types=1);

namespace App\Controllers;

class Dashboard extends BaseController
{
    /**
     * Member dashboard — requires auth (enforced by AuthFilter).
     */
    public function index(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $this->loadDaluyanDb();
        daluyan_session_start();

        $user = daluyan_current_user();
        // Redirect executives/advisers to executive dashboard
        if (daluyan_is_executive_workspace_user($user)) {
            return redirect()->to('/executive/dashboard');
        }

        // The page reuses the account resolved above instead of looking the
        // signed-in officer up a second time.
        return view('pages/my_dashboard', ['user' => $user]);
    }
}
