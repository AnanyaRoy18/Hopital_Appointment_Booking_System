<?php
session_start();
require_once 'config/database.php';

// Simple Router
$route = isset($_GET['route']) ? $_GET['route'] : 'login';

switch ($route) {
    case 'login':
        require_once 'controllers/AuthController.php';
        (new AuthController())->login();
        break;
    case 'register': // NEW: Patient Registration
        require_once 'controllers/AuthController.php';
        (new AuthController())->register();
        break;
    case 'logout':
        require_once 'controllers/AuthController.php';
        (new AuthController())->logout();
        break;
    case 'patient_dashboard':
        require_once 'controllers/PatientController.php';
        (new PatientController())->dashboard();
        break;
    case 'api_get_slots':
        require_once 'controllers/PatientController.php';
        (new PatientController())->getAvailableSlots();
        break;
    case 'api_book_appointment': // NEW: Actually save the booking
        require_once 'controllers/PatientController.php';
        (new PatientController())->bookAppointment();
        break;
    case 'api_cancel_appointment': // NEW: Cancel booking
        require_once 'controllers/PatientController.php';
        (new PatientController())->cancelAppointment();
        break;
    case 'doctor_dashboard':
        require_once 'controllers/DoctorController.php';
        (new DoctorController())->dashboard();
        break;
    case 'api_update_status':
        require_once 'controllers/DoctorController.php';
        (new DoctorController())->updateAppointmentStatus();
        break;
    case 'update_doctor_profile': // NEW: Doctor Profile update
        require_once 'controllers/DoctorController.php';
        (new DoctorController())->updateProfile();
        break;
    case 'add_leave_date': // NEW: Doctor Leave
        require_once 'controllers/DoctorController.php';
        (new DoctorController())->addLeave();
        break;
    default:
        echo "404 Not Found";
        break;

    case 'patient_profile': // NEW: Patient Profile Page
        require_once 'controllers/PatientController.php';
        (new PatientController())->profile();
        break;
    case 'update_patient_profile': // NEW: Process Patient Profile Update
        require_once 'controllers/PatientController.php';
        (new PatientController())->updateProfile();
        break;
    case 'doctor_profile': // NEW: Doctor Profile Page
        require_once 'controllers/DoctorController.php';
        (new DoctorController())->profile();
        break;
}
?>