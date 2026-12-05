<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ExecutiveFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        require_once ROOTPATH . 'database.php';
        daluyan_session_start();
        $user = daluyan_current_user();
        if (!$user) {
            return redirect()->to('/login');
        }
        if (!daluyan_is_executive_workspace_user($user)) {
            $path = trim($request->getUri()->getPath(), '/');
            // Finance Officers and CommFIMA members reach the fund review queue
            // even though the rest of /executive/* stays closed to them.
            $isFundQueue = str_starts_with($path, 'executive/fund-requests');
            if (!$isFundQueue || !daluyan_can_review_fund_requests($user)) {
                return redirect()->to('/my-dashboard');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing needed
    }
}
