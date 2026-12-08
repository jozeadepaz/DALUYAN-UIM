<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public pages
$routes->get('/', 'Home::index', ['filter' => 'guest']);
$routes->get('login', 'Auth::loginPage', ['filter' => 'guest']);
$routes->post('login', 'Auth::login');
$routes->post('logout', 'Auth::logout');
$routes->get('council-services', 'Home::councilServices', ['filter' => 'auth']);
$routes->post('fund-requests', 'FundRequests::submit', ['filter' => 'auth']);
$routes->get('fund-requests/confirmation/(:segment)', 'FundRequests::confirmation/$1', ['filter' => 'auth']);

// Existing API actions mapped to explicit CI4 controller routes.
$routes->group('api', function ($routes) {
    $routes->get('session',    'Api::session');
    $routes->get('workspace',  'Api::workspace');
    $routes->get('directory',  'Api::directory');
    $routes->get('dashboard',  'Api::dashboard');
    $routes->get('attendance-clock', 'Api::attendanceClock');
    $routes->get('dtn-requests', 'Api::dtnRequests');
    $routes->get('committees', 'Api::committees');
    $routes->get('account-directory', 'Api::accountDirectory');
    $routes->post('account-status', 'Api::accountStatus');
    $routes->post('account-create', 'Api::accountCreate');
    $routes->post('account-update', 'Api::accountUpdate');
    $routes->post('account-remove', 'Api::accountRemove');
    $routes->post('account-activate-all', 'Api::accountActivateAll');
    $routes->get('fund-requests-pending', 'Api::fundRequestsPending');
    $routes->post('login',     'Api::login');
    $routes->post('logout',    'Api::logout');
    $routes->post('attendance-review', 'Api::attendanceReview');
    $routes->post('dtn-review',  'Api::dtnReview');
    $routes->post('dtn-notify',  'Api::dtnNotify');
    $routes->post('event-save',  'Api::eventSave');
    $routes->post('dtn',         'Api::dtn');
    $routes->post('duty',        'Api::duty');
    $routes->post('duty-punch',  'Api::dutyPunch');
    $routes->post('leave',       'Api::leave');
    $routes->post('import-dtn',  'Api::importDtn');
    $routes->post('import-duty', 'Api::importDuty');
    $routes->post('import-leave', 'Api::importLeave');
    $routes->post('import-events', 'Api::importEvents');
    $routes->post('import-fund', 'Api::importFund');
});

// Member dashboard — requires auth. Every tab is its own page so the member
// workspace keeps the same shape as the executive workspace.
$routes->get('my-dashboard', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('my-dashboard/attendance', 'Dashboard::attendance', ['filter' => 'auth']);
$routes->get('my-dashboard/approvals', 'Dashboard::approvals', ['filter' => 'auth']);
$routes->get('my-dashboard/dtn', 'Dashboard::dtn', ['filter' => 'auth']);
$routes->get('my-dashboard/fund', 'FundRequests::myRequests', ['filter' => 'auth']);
$routes->get('my-dashboard/fund/(:num)/summary', 'FundRequests::mySummary/$1', ['filter' => 'auth']);
$routes->get('my-dashboard/fund/(:num)/file/(:segment)', 'FundRequests::myFile/$1/$2', ['filter' => 'auth']);
$routes->get('my-dashboard/leave', 'Dashboard::leave', ['filter' => 'auth']);

// Account profile — the officer's own details and the reusable e-signature.
$routes->get('profile', 'Profile::index', ['filter' => 'auth']);
$routes->get('profile/signature', 'Profile::signature', ['filter' => 'auth']);
$routes->post('profile', 'Profile::save', ['filter' => 'auth']);

// Document attached to a released DTN request — requestor, filer, and reviewers.
$routes->get('dtn-approval/(:num)', 'DtnApprovals::download/$1', ['filter' => 'auth']);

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
    $routes->post('leave/(:num)/review', 'Executive::leaveReview/$1');
    $routes->get('archive',    'Executive::archive');
    $routes->get('records',    'Executive::records');
    $routes->get('fund-requests', 'FundRequests::index');
    $routes->get('fund-requests/(:num)/summary', 'FundRequests::summary/$1');
    $routes->get('fund-requests/(:num)/file/(:segment)', 'FundRequests::file/$1/$2');
    $routes->post('fund-requests/(:num)/review', 'FundRequests::review/$1');
    $routes->post('fund-requests/(:num)/retry-email', 'FundRequests::retryEmail/$1');
    $routes->post('fund-requests/(:num)/retry-confirmation', 'FundRequests::retryConfirmation/$1');
});

// Compatibility URLs redirect old bookmarks through the CI4 controllers and filters.
$routes->get('login.html', 'Auth::loginPage', ['filter' => 'guest']);
$routes->get('council-services.php', 'Home::councilServices', ['filter' => 'auth']);
$routes->get('my-dashboard.php', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('executive-dashboard.php', 'Executive::dashboard', ['filter' => 'executive']);
$routes->get('executive-dtn.php', 'Executive::dtn', ['filter' => 'executive']);
$routes->get('executive-approvals.php', 'Executive::approvals', ['filter' => 'executive']);
$routes->get('executive-attendance.php', 'Executive::attendance', ['filter' => 'executive']);
$routes->get('executive-events.php', 'Executive::events', ['filter' => 'executive']);
$routes->get('executive-attendance-reports.php', 'Executive::reports', ['filter' => 'executive']);
$routes->get('executive-committees.php', 'Executive::committees', ['filter' => 'executive']);
$routes->get('executive-leave.php', 'Executive::leave', ['filter' => 'executive']);
$routes->get('executive-archive.php', 'Executive::archive', ['filter' => 'executive']);
$routes->get('executive-records.php', 'Executive::records', ['filter' => 'executive']);
