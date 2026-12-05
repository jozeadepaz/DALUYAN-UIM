<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class GuestFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        require_once ROOTPATH . 'database.php';
        daluyan_session_start();
        $user = daluyan_current_user();
        if ($user === null) {
            return null;
        }

        if (in_array($user['role'], ['adviser', 'executive'], true)) {
            return redirect()->to('/executive/dashboard');
        }

        return redirect()->to('/my-dashboard');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
