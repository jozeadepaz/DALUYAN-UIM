<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Security extends BaseConfig
{
    /**
     * CSRF tokens are stored in the session because the API controllers
     * validate the same token against $_SESSION['csrf'].
     */
    public string $csrfProtection = 'session';

    public bool $tokenRandomize = false;

    public string $tokenName = 'csrf_token';

    public string $headerName = 'X-CSRF-Token';

    public string $cookieName = 'csrf_cookie';

    public int $expires = 7200;

    public bool $regenerate = true;

    public bool $redirect = false;
}
