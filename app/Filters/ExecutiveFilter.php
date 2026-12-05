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
        if (!in_array($user['role'], ['adviser', 'executive'], true)) {
            $path = trim($request->getUri()->getPath(), '/');
            $isFundQueue = str_starts_with($path, 'executive/fund-requests');
            if (!$isFundQueue || !in_array('CommFIMA', $user['assignments'] ?? [], true)) {
                return redirect()->to('/my-dashboard');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing needed
    }
}
