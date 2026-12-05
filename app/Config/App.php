<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    /**
     * Base site URL, WITH a trailing slash.
     */
    public string $baseURL = 'http://localhost:8080/';

    /**
     * Other hostnames that may be accepted in addition to the baseURL host.
     *
     * @var list<string>
     */
    public array $allowedHostnames = [];

    /**
     * The front controller is always removed by the bundled .htaccess files,
     * so generated URLs must not include it.
     */
    public string $indexPage = '';

    public string $uriProtocol = 'REQUEST_URI';

    public string $permittedURIChars = 'a-z 0-9~%.:_\-';

    public string $defaultLocale = 'en';

    public bool $negotiateLocale = false;

    public array $supportedLocales = ['en'];

    public string $appTimezone = 'Asia/Manila';

    public string $charset = 'UTF-8';

    public bool $forceGlobalSecureRequests = false;

    /**
     * @var list<string>
     */
    public array $proxyIPs = [];

    public bool $CSPEnabled = false;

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
