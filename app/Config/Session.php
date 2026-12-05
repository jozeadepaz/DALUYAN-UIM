<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Session\Handlers\FileHandler;

class Session extends BaseConfig
{
    /**
     * The session storage handler. FileHandler keeps session data inside
     * writable/session so it stays outside the document root.
     */
    public string $driver = FileHandler::class;

    /**
     * Shared with the legacy database.php session bootstrap so both code
     * paths read and write the same session.
     */
    public string $cookieName = 'daluyan_session';

    public int $expiration = 0;

    public string $savePath = WRITEPATH . 'session';

    public bool $matchIP = false;

    public int $timeToUpdate = 300;

    public bool $regenerateDestroy = false;

    public ?string $DBGroup = null;

    public int $lockRetryInterval = 100_000;

    public int $lockMaxRetries = 300;
}
