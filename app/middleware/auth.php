<?php
// app/middleware/auth.php

function requireLogin() {
    if (!isset($_SESSION['user'])) {
        header('Location: /?path=auth/login');
        exit();
    }
}

function requireRole(array $allowedRoles) {
    requireLogin();
    if (!in_array($_SESSION['user']['role'], $allowedRoles)) {
        header('Location: /?path=auth/login');
        exit();
    }
}