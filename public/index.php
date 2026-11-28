<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../config/config.php';
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../src/Support/helpers.php';
foreach (['User','School','Event','Registration'] as $file) require_once __DIR__.'/../src/Models/'.$file.'.php';
require_once __DIR__.'/../src/Services/AuthService.php';
foreach ([
    'AuthController','DashboardController','SchoolController','EventController',
    'RegistrationController','ApiController'] as $file) 
    require_once __DIR__.'/../src/Controllers/'.$file.'.php';

$pdo=db();
$userModel=new User($pdo); $schoolModel=new School($pdo); $eventModel=new Event($pdo); $registrationModel=new Registration($pdo);
$auth=new AuthController(new AuthService($userModel),$userModel);
$page=$_GET['page']??(current_user()?'dashboard':'login');
if ($page==='setup') {$auth->setup(); exit;}
if ($page==='login') {$auth->login(); exit;}
if ($page==='register') {$auth->register(); exit;}
if ($page==='logout' && $_SERVER['REQUEST_METHOD']==='POST') {$auth->logout();}
if ($page==='api-events') {(new ApiController($eventModel))->events();}
if ($page==='dashboard') {(new DashboardController($pdo))->index(); exit;}
if ($page==='schools') {(new SchoolController($schoolModel))->index(); exit;}
if ($page==='school-save' && $_SERVER['REQUEST_METHOD']==='POST') {(new SchoolController($schoolModel))->save();}
if ($page==='school-delete' && $_SERVER['REQUEST_METHOD']==='POST') {(new SchoolController($schoolModel))->delete();}
if ($page==='events') {(new EventController($eventModel,$schoolModel))->index(); exit;}
if ($page==='event-save' && $_SERVER['REQUEST_METHOD']==='POST') {(new EventController($eventModel,$schoolModel))->save();}
if ($page==='event-delete' && $_SERVER['REQUEST_METHOD']==='POST') {(new EventController($eventModel,$schoolModel))->delete();}
if ($page==='registrations') {(new RegistrationController($registrationModel,$eventModel))->index(); exit;}
if ($page==='registration-save' && $_SERVER['REQUEST_METHOD']==='POST') {(new RegistrationController($registrationModel,$eventModel))->save();}
if ($page==='registration-status' && $_SERVER['REQUEST_METHOD']==='POST') {(new RegistrationController($registrationModel,$eventModel))->status();}
if ($page==='registration-delete' && $_SERVER['REQUEST_METHOD']==='POST') {(new RegistrationController($registrationModel,$eventModel))->delete();}
http_response_code(404); echo 'Page not found.';
