<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use App\Filters\AuthFilter;
use App\Filters\ExecutiveFilter;

class Filters extends BaseFilters
{
    /**
     * Configures filter aliases.
     *
     * @var array<string, class-string|list<class-string>>
     */
    public array $aliases = [
        'csrf'          => \CodeIgniter\Filters\CSRF::class,
        'toolbar'       => \CodeIgniter\Filters\DebugToolbar::class,
        'honeypot'      => \CodeIgniter\Filters\Honeypot::class,
        'invalidchars'  => \CodeIgniter\Filters\InvalidChars::class,
        'secureheaders' => \CodeIgniter\Filters\SecureHeaders::class,
        'auth'          => AuthFilter::class,
        'executive'     => ExecutiveFilter::class,
    ];

    /**
     * List of filter aliases that are always applied.
     *
     * @var array<string, array<string, array<string, string>>>
     */
    public array $globals = [
        'before' => [
            // Apply CSRF to all routes except the legacy api.php login endpoint
            'csrf' => ['except' => ['api/login']],
        ],
        'after' => [],
    ];

    /**
     * List of filter aliases that apply to specific HTTP methods.
     *
     * @var array<string, list<string>>
     */
    public array $methods = [];

    /**
     * List of filter aliases applied to specific routes.
     *
     * @var array<string, list<string>>
     */
    public array $filters = [];
}
