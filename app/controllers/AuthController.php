<?php
session_start();
require_once '../models/UserModel.php';

class AuthController
{
    private $userModel;

    public function __construct($db)
    {
        $this->userModel = new UserModel($db);
    }

    public function login()
    {
        if ($_POST) {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->login($email, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['logged_in'] = true;

                header("Location: dashboard.php");
                exit;
            } else {
                $_SESSION['error'] = "Email atau password salah!";
                header("Location: login.php");
                exit;
            }
        }
    }

    public function register()
    {
        if ($_POST) {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if ($password !== $confirm_password) {
                $_SESSION['error'] = "Password tidak cocok!";
                header("Location: register.php");
                exit;
            }

            if ($this->userModel->register($name, $email, $password)) {
                $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
                header("Location: login.php");
                exit;
            } else {
                $_SESSION['error'] = "Registrasi gagal!";
                header("Location: register.php");
                exit;
            }
        }
    }

    public function logout()
    {
        session_destroy();
        header("Location: login.php");
        exit;
    }

    public function isLoggedIn()
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public function isAdmin()
    {
        return $this->isLoggedIn() && $_SESSION['user_role'] === 'admin';
    }

    public function requireAuth()
    {
        if (!$this->isLoggedIn()) {
            header("Location: login.php");
            exit;
        }
    }

    public function requireAdmin()
    {
        $this->requireAuth();
        if (!$this->isAdmin()) {
            header("Location: dashboard.php");
            exit;
        }
    }
}
