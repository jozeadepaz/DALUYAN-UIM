<?php

declare(strict_types=1);

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected IncomingRequest|CLIRequest $request;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Return the current session user array, or null if not authenticated.
     */
    protected function currentUser(): ?array
    {
        return session()->get('user') ?: null;
    }

    /**
     * Return the current user or redirect to login.
     * Note: call only in contexts where a redirect is a valid response.
     */
    protected function requireUser(): array|\CodeIgniter\HTTP\RedirectResponse
    {
        $user = $this->currentUser();
        if (!$user) {
            return redirect()->to('/login');
        }

        return $user;
    }

    /**
     * Load database.php once and make its functions available.
     */
    protected function loadDaluyanDb(): void
    {
        static $loaded = false;
        if (!$loaded) {
            require_once ROOTPATH . 'database.php';
            $loaded = true;
        }
    }
}
