<?php

declare(strict_types=1);

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Executive extends BaseController
{
    private function boot(): ?array
    {
        $this->loadDaluyanDb();
        daluyan_session_start();
        return daluyan_current_user();
    }

    private function dashboardView(string $activePage, string $title, string $headerTitle, string $viewName, array $extra = []): string
    {
        $user = $this->boot();
        $csrfToken  = htmlspecialchars((string) ($_SESSION['csrf'] ?? ''), ENT_QUOTES, 'UTF-8');
        $safeRole   = htmlspecialchars(ucfirst((string) $user['role']), ENT_QUOTES, 'UTF-8');

        return view('executive/' . $viewName, $extra + [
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
        return $this->dashboardView('committees', 'Activation', 'Account activation', 'committees');
    }

    public function leave(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $user = $this->boot();
        $canReviewLeave = daluyan_can_review_leave($user);
        return $this->dashboardView('leave', 'Leave review', 'Leave review queue', 'leave', [
            'canReviewLeave' => $canReviewLeave,
            'queue'   => $canReviewLeave ? daluyan_leave_queue($user) : [],
            'summary' => $canReviewLeave ? daluyan_leave_review_summary($user)
                : ['pending' => 0, 'approved' => 0, 'rejected' => 0, 'oldestPendingDays' => 0],
        ]);
    }

    public function leaveReview(int $id): ResponseInterface
    {
        $user = $this->boot();
        try {
            $decision = (string) $this->request->getPost('decision');
            $remarks  = trim((string) $this->request->getPost('remarks'));
            if (mb_strlen($remarks) > 2000) {
                return redirect()->back()->with('error', 'Keep review remarks under 2000 characters.');
            }
            $result = daluyan_review_leave_request($user, $id, $decision, $remarks);
            return redirect()->to(base_url('executive/leave'))->with(
                'message',
                'Leave request for ' . $result['officerName'] . ' '
                    . ($decision === 'approved' ? 'approved' : 'rejected') . '.'
            );
        } catch (\DomainException $error) {
            return redirect()->back()->with('error', $error->getMessage());
        } catch (\Throwable $error) {
            log_message('error', 'Leave review failed: {message}', ['message' => $error->getMessage()]);
            return redirect()->back()->with('error', 'Unable to save the leave decision.');
        }
    }

    public function archive(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $user = $this->boot();
        return $this->dashboardView('archive', 'Archive', 'Reviewed documents archive', 'archive', [
            'documents' => daluyan_archive_documents($user),
        ]);
    }

    public function records(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        return $this->dashboardView('records', 'Recent records', 'Council record register', 'records');
    }
}
