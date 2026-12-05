<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\App as BaseApp;

class App extends BaseApp
{
    public string $baseURL = 'http://localhost:8080/';

    public string $defaultLocale = 'en';

    public string $negotiateLocale = '';

    public array $supportedLocales = ['en'];

    public string $appTimezone = 'Asia/Manila';

    public string $charset = 'UTF-8';

    public bool $forceGlobalSecureRequests = false;

    public string $proxyIPs = '';

    public function __construct()
    {
        parent::__construct();

        $envBase = getenv('CI_BASE_URL');
        if (is_string($envBase) && $envBase !== '') {
            $this->baseURL = rtrim($envBase, '/') . '/';
        }

        $environment = getenv('CI_ENVIRONMENT');
        $this->forceGlobalSecureRequests = $environment === 'production';
    }
}
