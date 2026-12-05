<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\Security as BaseSecurity;

class Security extends BaseSecurity
{
    public string $csrfProtection = 'session';

    public string $tokenName = 'csrf_token';

    public string $headerName = 'X-CSRF-Token';

    public string $cookieName = 'csrf_cookie';

    public int $expires = 7200;

    public bool $regenerate = true;

    public bool $redirect = false;
}
