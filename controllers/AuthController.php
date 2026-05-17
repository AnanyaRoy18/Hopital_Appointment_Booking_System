<?php
require_once 'models/User.php';

class AuthController {

// Add inside AuthController class
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $user = new User($db);

            $success = $user->register_patient(
                $_POST['name'], $_POST['email'], $_POST['password'], 
                $_POST['phone'], $_POST['dob'], $_POST['gender'], $_POST['blood_group']
            );

            if ($success) {
                header("Location: index.php?route=login&msg=registered");
            } else {
                $error = "Registration failed. Email might already exist.";
                require_once 'views/auth/register.php';
            }
        } else {
            require_once 'views/auth/register.php';
        }
    }
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $user = new User($db);

            $email = $_POST['email'];
            $password = $_POST['password'];

            $loggedInUser = $user->login($email, $password);

            if ($loggedInUser) {
                $_SESSION['user_id'] = $loggedInUser['id'];
                $_SESSION['role'] = $loggedInUser['role'];
                $_SESSION['name'] = $loggedInUser['name'];

                if ($loggedInUser['role'] == 'patient') header("Location: index.php?route=patient_dashboard");
                else if ($loggedInUser['role'] == 'doctor') header("Location: index.php?route=doctor_dashboard");
                exit;
            } else {
                $error = "Invalid credentials!";
                require_once 'views/auth/login.php';
            }
        } else {
            require_once 'views/auth/login.php';
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
    }
}
?>