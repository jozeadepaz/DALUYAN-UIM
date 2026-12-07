<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use App\Filters\AuthFilter;
use App\Filters\ExecutiveFilter;
use App\Filters\GuestFilter;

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
        'cors'          => \CodeIgniter\Filters\Cors::class,
        // Required filters: these aliases must keep their framework-provided names.
        'forcehttps'    => \CodeIgniter\Filters\ForceHTTPS::class,
        'pagecache'     => \CodeIgniter\Filters\PageCache::class,
        'performance'   => \CodeIgniter\Filters\PerformanceMetrics::class,
        'auth'          => AuthFilter::class,
        'executive'     => ExecutiveFilter::class,
        'guest'         => GuestFilter::class,
    ];

    /**
     * List of filter aliases that are always applied.
     *
     * @var array<string, array<string, array<string, string>>>
     */
    public array $globals = [
        'before' => [
            // API writes validate the session token in Api; browser forms use CI4 CSRF.
            'csrf' => ['except' => ['api/*']],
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
