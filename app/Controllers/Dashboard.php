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
        if ($user === null) {
            return redirect()->to('/login');
        }

        // Redirect executives/advisers to executive dashboard
        if (in_array($user['role'], ['adviser', 'executive'], true)) {
            return redirect()->to('/executive/dashboard');
        }

        $csrfToken = htmlspecialchars((string) ($_SESSION['csrf'] ?? ''), ENT_QUOTES, 'UTF-8');

        return view('pages/my_dashboard', [
            'user'      => $user,
            'csrfToken' => $csrfToken,
        ]);
    }
}
