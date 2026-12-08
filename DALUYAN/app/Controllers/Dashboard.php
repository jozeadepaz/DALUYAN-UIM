<?php

declare(strict_types=1);

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

/**
 * Member workspace.
 *
 * Every tab is its own page, drawn in the same shell as the executive pages, so
 * the browser URL, the sidebar, and the back button all follow the tab. The rows
 * on each page come from daluyan_scope_predicate(), which limits a committee
 * head to the co-heads and members of their own committees.
 */
class Dashboard extends BaseController
{
    private function boot(): ?array
    {
        $this->loadDaluyanDb();
        daluyan_session_start();
        return daluyan_current_user();
    }

    /**
     * Render one member page.
     *
     * Advisers, higher executives, and the executives who hold an approval seat
     * own the executive workspace, so they are handed to the matching executive
     * page instead of a second, narrower copy of the same tables.
     */
    private function memberView(string $activePage, string $title, string $headerTitle, string $viewName, string $executivePath): string|RedirectResponse
    {
        $user = $this->boot();
        if ($user === null) {
            return redirect()->to('/login');
        }
        if (daluyan_is_executive_workspace_user($user)) {
            return redirect()->to($executivePath);
        }

        return view('member/' . $viewName, [
            'user'        => $user,
            'csrfToken'   => htmlspecialchars((string) ($_SESSION['csrf'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'activePage'  => $activePage,
            'title'       => $title,
            'headerTitle' => $headerTitle,
            'safeRole'    => htmlspecialchars(ucfirst((string) $user['role']), ENT_QUOTES, 'UTF-8'),
        ]);
    }

    public function index(): string|RedirectResponse
    {
        return $this->memberView('overview', 'My Dashboard', 'Overview / My Dashboard', 'overview', '/executive/dashboard');
    }

    public function attendance(): string|RedirectResponse
    {
        return $this->memberView('attendance', 'Attendance', 'Attendance / My Dashboard', 'attendance', '/executive/attendance');
    }

    /**
     * Duty entries waiting for a decision.
     *
     * The tab is drawn only for accounts that may review (adviser, higher
     * executive, Secretariat, CommAIRS, committee leads); everyone else is sent
     * back to their overview instead of a page that would refuse them.
     */
    public function approvals(): string|RedirectResponse
    {
        $user = $this->boot();
        if ($user === null) {
            return redirect()->to('/login');
        }
        if (!daluyan_is_executive_workspace_user($user) && !daluyan_can_review_attendance($user)) {
            return redirect()->to('/my-dashboard');
        }
        return $this->memberView('approvals', 'Pending Approvals', 'Pending Approvals / My Dashboard', 'approvals', '/executive/approvals');
    }

    public function dtn(): string|RedirectResponse
    {
        return $this->memberView('dtn', 'DTN Requests', 'DTN Requests / My Dashboard', 'dtn', '/executive/dtn');
    }

    public function leave(): string|RedirectResponse
    {
        return $this->memberView('leave', 'Leave Of Absence', 'Leave Of Absence / My Dashboard', 'leave', '/executive/leave');
    }
}
