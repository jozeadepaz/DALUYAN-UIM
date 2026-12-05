<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Database\Config as BaseDatabase;

class Database extends BaseDatabase
{
    public string $defaultGroup = 'default';

    public array $default = [
        'DSN'             => '',
        'hostname'        => '',
        'username'        => '',
        'password'        => '',
        'database'        => 'daluyan_uim',
        'DBDriver'        => 'MySQLi',
        'DBPrefix'        => '',
        'pConnect'        => false,
        'DBDebug'         => false,
        'charset'         => 'utf8mb4',
        'DBCollat'        => 'utf8mb4_unicode_ci',
        'swapPre'         => '',
        'encrypt'         => false,
        'compress'        => false,
        'strictOn'        => false,
        'failover'        => [],
        'port'            => 3306,
        'numericDateTime' => false,
    ];

    public function __construct()
    {
        parent::__construct();

        $this->default['hostname'] = getenv('DALUYAN_DB_HOST') ?: '127.0.0.1';
        $this->default['username'] = getenv('DALUYAN_DB_USER') ?: '';
        $this->default['password'] = getenv('DALUYAN_DB_PASSWORD') ?: '';
        $this->default['database'] = getenv('DALUYAN_DB_NAME') ?: 'daluyan_uim';
        $this->default['port'] = (int) (getenv('DALUYAN_DB_PORT') ?: 3306);
        $dsn = getenv('DALUYAN_CI_DSN');
        if (is_string($dsn) && $dsn !== '') {
            $this->default['DSN'] = $dsn;
        }
        $this->default['DBDebug']  = (ENVIRONMENT !== 'production');
    }
}
