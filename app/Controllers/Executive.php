<?php

declare(strict_types=1);

namespace App\Controllers;

class Executive extends BaseController
{
    private function boot(): ?array
    {
        $this->loadDaluyanDb();
        daluyan_session_start();
        return daluyan_current_user();
    }

    private function dashboardView(string $activePage, string $title, string $headerTitle, string $viewName): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $user = $this->boot();
        if ($user === null) {
            return redirect()->to('/login');
        }

        $csrfToken  = htmlspecialchars((string) ($_SESSION['csrf'] ?? ''), ENT_QUOTES, 'UTF-8');
        $safeRole   = htmlspecialchars(ucfirst((string) $user['role']), ENT_QUOTES, 'UTF-8');

        return view('executive/' . $viewName, [
            'user'        => $user,
            'csrfToken'   => $csrfToken,
            'activePage'  => $activePage,
            'title'       => $title,
            'headerTitle' => $headerTitle,
            'safeRole'    => $safeRole,
        ]);
    }

    public function dashboard(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        return $this->dashboardView('overview', 'Dashboard', 'Executive dashboard', 'dashboard');
    }

    public function dtn(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        return $this->dashboardView('dtn', 'DTN requests', 'DTN request review', 'dtn');
    }

    public function approvals(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        return $this->dashboardView('approvals', 'Pending Attendance Approvals', 'Pending attendance approvals', 'approvals');
    }

    public function attendance(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        return $this->dashboardView('attendance', 'Attendance', 'Attendance tracker', 'attendance');
    }

    public function events(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        return $this->dashboardView('events', 'Events', 'Event attendance', 'events');
    }

    public function reports(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        return $this->dashboardView('reports', 'Attendance Reports & Export', 'Attendance reports', 'attendance_reports');
    }

    public function committees(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        return $this->dashboardView('committees', 'Committees', 'Committee overview', 'committees');
    }

    public function leave(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        return $this->dashboardView('leave', 'Leave of Absence', 'Leave of absence', 'leave');
    }

    public function records(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        return $this->dashboardView('records', 'Recent records', 'Council record register', 'records');
    }

    public function tools(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        return $this->dashboardView('tools', 'Mechanism tools', 'Council workflow toolkit', 'tools');
    }
}
