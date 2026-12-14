<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// 1. Public Routes
$routes->get('/', 'Home::index');
$routes->post('submit-complaint', 'Home::submitComplaint');

// Dedicated Shareable Complaint Link (Link Khusus Pembuatan Aduan)
$routes->get('lapor', 'Home::lapor');
$routes->get('aduan', 'Home::lapor');
$routes->get('buat-aduan', 'Home::lapor');
$routes->post('lapor', 'Home::submitComplaint');
$routes->post('aduan', 'Home::submitComplaint');

$routes->get('tracking', 'Tracking::index');
$routes->post('tracking/search', 'Tracking::search');
$routes->get('tracking/(:segment)', 'Tracking::detail/$1');
$routes->post('tracking/confirm/(:segment)', 'Tracking::confirm/$1');

// Public ISP Evaluation Survey
$routes->get('survei', 'Survey::index');
$routes->get('survey', 'Survey::index');
$routes->get('survei/f/(:segment)', 'Survey::index/$1');
$routes->get('survey/f/(:segment)', 'Survey::index/$1');
$routes->post('survei/kirim', 'Survey::submit');
$routes->get('survei/sukses', 'Survey::success');

// 2. Webhooks
$routes->post('api/webhooks/cloudchat', '\App\Controllers\Api\CloudChatWebhook::index');

// 3. Admin Authentication
$routes->get('admin/login', '\App\Controllers\Admin\Auth::login');
$routes->post('admin/login', '\App\Controllers\Admin\Auth::login');
$routes->get('admin/logout', '\App\Controllers\Admin\Auth::logout');

// 4. Admin Protected Routes
$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', '\App\Controllers\Admin\Dashboard::index');
    $routes->get('dashboard', '\App\Controllers\Admin\Dashboard::index');

    // Complaints
    $routes->get('complaints', '\App\Controllers\Admin\Complaints::index');
    $routes->get('complaints/status/(:segment)', '\App\Controllers\Admin\Complaints::byStatus/$1');
    $routes->get('complaints/detail/(:num)', '\App\Controllers\Admin\Complaints::detail/$1');
    $routes->post('complaints/update-status/(:num)', '\App\Controllers\Admin\Complaints::updateStatus/$1');
    $routes->post('complaints/broadcast-group/(:num)', '\App\Controllers\Admin\Complaints::broadcastGroup/$1');
    $routes->post('complaints/assign-technician/(:num)', '\App\Controllers\Admin\Complaints::assignTechnician/$1');
    $routes->post('complaints/add-note/(:num)', '\App\Controllers\Admin\Complaints::addNote/$1');
    $routes->post('complaints/resolve/(:num)', '\App\Controllers\Admin\Complaints::resolve/$1');
    $routes->post('complaints/delete/(:num)', '\App\Controllers\Admin\Complaints::delete/$1');

    // OPD
    $routes->get('opd', '\App\Controllers\Admin\Opd::index');
    $routes->post('opd/save', '\App\Controllers\Admin\Opd::save');
    $routes->post('opd/delete/(:num)', '\App\Controllers\Admin\Opd::delete/$1');

    // Technicians
    $routes->get('technicians', '\App\Controllers\Admin\Technicians::index');
    $routes->post('technicians/save', '\App\Controllers\Admin\Technicians::save');
    $routes->post('technicians/delete/(:num)', '\App\Controllers\Admin\Technicians::delete/$1');

    // Problem Categories
    $routes->get('categories', '\App\Controllers\Admin\ProblemCategories::index');
    $routes->post('categories/save', '\App\Controllers\Admin\ProblemCategories::save');
    $routes->post('categories/delete/(:num)', '\App\Controllers\Admin\ProblemCategories::delete/$1');

    // Internet Services (WMS & HSI Telkom)
    $routes->get('internet-services', '\App\Controllers\Admin\InternetServices::index');
    $routes->post('internet-services/save', '\App\Controllers\Admin\InternetServices::save');
    $routes->get('internet-services/delete/(:num)', '\App\Controllers\Admin\InternetServices::delete/$1');
    $routes->get('internet-services/ajax-search', '\App\Controllers\Admin\InternetServices::ajaxSearch');
    $routes->post('internet-services/link-complaint', '\App\Controllers\Admin\InternetServices::linkComplaint');
    $routes->get('internet-services/unlink-complaint/(:num)', '\App\Controllers\Admin\InternetServices::unlinkComplaint/$1');

    // WhatsApp Gateway
    $routes->get('whatsapp', '\App\Controllers\Admin\WhatsAppGateway::index');
    $routes->post('whatsapp/update-settings', '\App\Controllers\Admin\WhatsAppGateway::updateSettings');
    $routes->post('whatsapp/test-connection', '\App\Controllers\Admin\WhatsAppGateway::testConnection');
    $routes->post('whatsapp/test-message', '\App\Controllers\Admin\WhatsAppGateway::sendTestMessage');
    $routes->post('whatsapp/test-group-message', '\App\Controllers\Admin\WhatsAppGateway::sendTestGroupMessage');
    $routes->post('whatsapp/resend/(:num)', '\App\Controllers\Admin\WhatsAppGateway::resend/$1');
    $routes->post('whatsapp/process-queue', '\App\Controllers\Admin\WhatsAppGateway::processQueue');

    // Reports
    $routes->get('reports', '\App\Controllers\Admin\Reports::index');
    $routes->get('reports/print', '\App\Controllers\Admin\Reports::printView');
    $routes->get('reports/export-excel', '\App\Controllers\Admin\Reports::exportExcel');

    // ISP Surveys
    $routes->get('surveys', '\App\Controllers\Admin\Surveys::index');
    $routes->get('surveys/forms', '\App\Controllers\Admin\Surveys::forms');
    $routes->post('surveys/create-form', '\App\Controllers\Admin\Surveys::createForm');
    $routes->post('surveys/set-default-form/(:num)', '\App\Controllers\Admin\Surveys::setDefaultForm/$1');
    $routes->post('surveys/toggle-form/(:num)', '\App\Controllers\Admin\Surveys::toggleForm/$1');
    $routes->post('surveys/delete-form/(:num)', '\App\Controllers\Admin\Surveys::deleteForm/$1');
    $routes->get('surveys/config', '\App\Controllers\Admin\Surveys::config');
    $routes->get('surveys/config/(:num)', '\App\Controllers\Admin\Surveys::config/$1');
    $routes->post('surveys/save-config', '\App\Controllers\Admin\Surveys::saveConfig');
    $routes->post('surveys/reset-config', '\App\Controllers\Admin\Surveys::resetConfig');
    $routes->get('surveys/export-excel', '\App\Controllers\Admin\Surveys::exportExcel');
    $routes->post('surveys/delete/(:num)', '\App\Controllers\Admin\Surveys::delete/$1');

    // Users
    $routes->get('users', '\App\Controllers\Admin\Users::index');
    $routes->post('users/save', '\App\Controllers\Admin\Users::save');
    $routes->post('users/delete/(:num)', '\App\Controllers\Admin\Users::delete/$1');

    // Settings
    $routes->get('settings', '\App\Controllers\Admin\Settings::index');
    $routes->post('settings/save-general', '\App\Controllers\Admin\Settings::saveGeneral');
    $routes->post('settings/save-template', '\App\Controllers\Admin\Settings::saveTemplate');
});
