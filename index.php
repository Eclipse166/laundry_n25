<?php
// Start session at the beginning
session_start();

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../core/control.php";

// Create global database connection
$database = new Database();
$GLOBALS['conn'] = $database->connect();

$page = $_GET['page'] ?? 'login';

require_once __DIR__ . "/../app/control/authcontrol.php";
$auth = new AuthController();

switch ($page) {
    case 'login': $auth->login(); break;
    case 'doLogin': $auth->doLogin(); break;
    case 'register': $auth->register(); break;
    case 'doRegister': $auth->doRegister(); break;
    case 'verify': $auth->verify(); break;
    case 'doVerify': $auth->doVerify(); break;
    case 'logout': $auth->logout(); break;
    case 'createKasir': $auth->createKasir(); break;
    case 'doCreateKasir': $auth->doCreateKasir(); break;
    case 'dashboard': require "../app/views/dashboard.php"; break;
}