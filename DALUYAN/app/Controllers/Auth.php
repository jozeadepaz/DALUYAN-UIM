<?php

declare(strict_types=1);

namespace App\Controllers;

class Auth extends BaseController
{
    /**
     * Render the login page.
     * GuestFilter redirects signed-in users before this page is rendered.
     */
    public function loginPage(): string
    {
        return view('pages/login');
    }

    /**
     * Handle login form POST.
     * Delegates credential verification to the existing database.php functions.
     */
    public function login(): \CodeIgniter\HTTP\RedirectResponse
    {
        $this->loadDaluyanDb();
        daluyan_session_start();

        $email    = strtolower((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)
            || !str_ends_with($email, '@g.batstate-u.edu.ph')
            || strlen($password) > 72) {
            return redirect()->to('/login')->with('error', 'Email or password is incorrect.');
        }

        $user = daluyan_find_user_by_email($email);

        if ($user === null
            || empty($user['active'])
            || !password_verify($password, (string) ($user['passwordHash'] ?? ''))) {
            return redirect()->to('/login')->with('error', 'Email or password is incorrect.');
        }

        // The one moment the plaintext is available: record it so the
        // Activation tab can show this officer's current password back.
        daluyan_record_signed_in_password($user, $password);

        session_regenerate_id(true);
        $_SESSION['user'] = daluyan_safe_user($user);
        $_SESSION['csrf'] = bin2hex(random_bytes(32));

        if (daluyan_is_executive_workspace_user($user)) {
            return redirect()->to('/executive/dashboard');
        }

        return redirect()->to('/my-dashboard');
    }

    /**
     * Handle logout POST.
     */
    public function logout(): \CodeIgniter\HTTP\RedirectResponse
    {
        $this->loadDaluyanDb();
        daluyan_session_start();

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $params['path'],
                'domain'   => $params['domain'],
                'secure'   => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => 'Strict',
            ]);
        }
        session_destroy();

        return redirect()->to('/login');
    }
}
