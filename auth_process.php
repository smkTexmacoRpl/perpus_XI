<?php
session_start();
require_once 'config/database.php';
require_once 'app/controllers/AuthController.php';

$database = new Database();
$db = $database->getConnection();

$authController = new AuthController($db);

$action = $_GET['action'] ?? '';

switch ($action) {
 case 'login':
  $authController->login();
  break;
 case 'register':
  $authController->register();
  break;
 case 'logout':
  $authController->logout();
  break;
 default:
  header("Location: login.php");
  exit;
}
