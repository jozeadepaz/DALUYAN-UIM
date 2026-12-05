<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public pages
$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::loginPage');
$routes->post('login', 'Auth::login');
$routes->post('logout', 'Auth::logout');
$routes->get('council-services', 'Home::councilServices');
$routes->get('mechanism-tools', 'Home::mechanismTools');

// API routes — these mirror the original api.php actions
$routes->group('api', function ($routes) {
    $routes->get('session',    'Api::session');
    $routes->get('workspace',  'Api::workspace');
    $routes->get('directory',  'Api::directory');
    $routes->get('dashboard',  'Api::dashboard');
    $routes->get('dtn-requests', 'Api::dtnRequests');
    $routes->get('committees', 'Api::committees');
    $routes->post('login',     'Api::login');
    $routes->post('logout',    'Api::logout');
    $routes->post('attendance-review', 'Api::attendanceReview');
    $routes->post('dtn-review',  'Api::dtnReview');
    $routes->post('dtn-notify',  'Api::dtnNotify');
    $routes->post('event-save',  'Api::eventSave');
    $routes->post('dtn',         'Api::dtn');
    $routes->post('duty',        'Api::duty');
    $routes->post('leave',       'Api::leave');
    $routes->post('import-dtn',  'Api::importDtn');
    $routes->post('import-duty', 'Api::importDuty');
    $routes->post('import-leave', 'Api::importLeave');
});

// Member dashboard — requires auth
$routes->get('my-dashboard', 'Dashboard::index', ['filter' => 'auth']);

// Executive dashboard — requires executive or adviser role
$routes->group('executive', ['filter' => 'executive'], function ($routes) {
    $routes->get('dashboard',  'Executive::dashboard');
    $routes->get('dtn',        'Executive::dtn');
    $routes->get('approvals',  'Executive::approvals');
    $routes->get('attendance', 'Executive::attendance');
    $routes->get('events',     'Executive::events');
    $routes->get('reports',    'Executive::reports');
    $routes->get('committees', 'Executive::committees');
    $routes->get('leave',      'Executive::leave');
    $routes->get('records',    'Executive::records');
    $routes->get('tools',      'Executive::tools');
});
