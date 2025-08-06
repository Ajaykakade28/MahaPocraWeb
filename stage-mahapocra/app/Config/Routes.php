<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::index');

$routes->get('/home','HomeController::home');

$routes->get('/document_phase1', 'HomeController::document_phase1');

$routes->get('/document', 'HomeController::document');

$routes->get('/government_resolutions','HomeController::government_resolutions');

$routes->get('/government_resolutions_phase1','HomeController::government_resolutions_phase1');

$routes->get('/guidelines','HomeController::guidelines');

$routes->get('/guidelines_phase1','HomeController::guidelines_phase1');

$routes->get('/contact','HomeController::contact');
 
$routes->get('/evaluation','HomeController::evaluation');

$routes->get('/user','HomeController::user');

$routes->get('/tender_notice','HomeController::tender_notice');

$routes->get('/tender_notice_phase1','HomeController::tender_notice_phase1');

$routes->get('/project','HomeController::project');

$routes->get('/about_us','HomeController::about_us');

$routes->get('/applications','HomeController::applications');

$routes->get('/faqs','HomeController::faqs');

$routes->get('/coming_soon','HomeController::coming_soon');

$routes->get('/coming_soon1','HomeController::coming_soon1');



$routes->get('/project_steering_committee','HomeController::project_steering_committee');

$routes->get('/feedback', 'FeedbackController::index');  // Show feedback form
$routes->post('/feedback/submitFeedback', 'FeedbackController::submitFeedback');  // Handle form submission
$routes->get('/feedback/success', 'FeedbackController::success');  // Show success page after submission


