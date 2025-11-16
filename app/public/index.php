<?php
session_start();
require_once '../config/database.php';

$path = $_GET['path'] ?? 'home';

// Routes
$routes = [
    'auth/login' => function () {
        require '../app/controllers/AuthController.php';
        (new AuthController())->showLogin();
    },
    'auth/login-process' => function () {
        require '../app/controllers/AuthController.php';
        (new AuthController())->login();
    },
    'auth/logout' => function () {
        require '../app/controllers/AuthController.php';
        (new AuthController())->logout();
    },
    'borrow/books' => function () {
        require '../app/controllers/BorrowController.php';
        (new BorrowController())->browseBooks();
    },
    'borrow/create' => function () {
        require '../app/controllers/BorrowController.php';
        (new BorrowController())->create();
    },
    'borrow/history' => function () {
        require '../app/controllers/BorrowController.php';
        (new BorrowController())->history();
    },
    'admin/borrowings' => function () {
        require '../app/controllers/BorrowController.php';
        (new BorrowController())->adminList();
    },
    'borrow/return' => function () {
        require '../app/controllers/BorrowController.php';
        (new BorrowController())->returnBook();
    },
];

if (isset($routes[$path])) {
    $routes[$path]();
} else {
    // Redirect ke login jika belum login
    if (!isset($_SESSION['user'])) {
        header('Location: /?path=auth/login');
    } else {
        // Default redirect berdasarkan role
        $role = $_SESSION['user']['role'];
        if ($role === 'admin') {
            header('Location: /?path=admin/borrowings');
        } else {
            header('Location: /?path=borrow/books');
        }
    }
}