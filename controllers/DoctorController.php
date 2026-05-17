<?php
require_once 'models/Appointment.php';

class DoctorController {
    public function __construct() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
            header("Location: index.php");
            exit;
        }
    }

   // Replace dashboard() method entirely with this:
    public function dashboard() {
        $database = new Database();
        $db = $database->getConnection();
        $appointment = new Appointment($db);
        require_once 'models/DoctorModel.php';
        $docModel = new DoctorModel($db);
        
        // Default to today, unless a date is passed in the URL (Calendar navigation)
        $viewDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

        $appointments = $appointment->getDoctorAppointmentsByDate($_SESSION['user_id'], $viewDate);
        $leaves = $docModel->getLeaveDates($_SESSION['user_id']); // Get absence days
        $earnings = $appointment->getDoctorEarnings($_SESSION['user_id']);
        
        require_once 'views/doctor/dashboard.php';
    }

    // Add this new method:
    public function profile() {
        $database = new Database();
        require_once 'models/DoctorModel.php';
        $docModel = new DoctorModel($database->getConnection());
        
        $profile = $docModel->getDoctorProfile($_SESSION['user_id']);
        require_once 'views/doctor/profile.php';
    }
    
    // Add Profile Update
    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            require_once 'models/DoctorModel.php';
            $docModel = new DoctorModel($database->getConnection());
            $docModel->updateProfile($_SESSION['user_id'], $_POST['fee'], $_POST['experience'], $_POST['license']);
            header("Location: index.php?route=doctor_dashboard");
        }
    }

    // Add Leave
    public function addLeave() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            require_once 'models/DoctorModel.php';
            $docModel = new DoctorModel($database->getConnection());
            $docModel->addLeaveDate($_SESSION['user_id'], $_POST['leave_date'], $_POST['reason']);
            header("Location: index.php?route=doctor_dashboard");
        }
    }

 public function updateAppointmentStatus() {
        header('Content-Type: application/json');
        
        $data = json_decode(file_get_contents('php://input'), true);
        $appointment_id = $data['id'] ?? null;
        $status = $data['status'] ?? null;
        $prescription = $data['prescription'] ?? null; // Capture prescription

        if ($appointment_id && $status) {
            $database = new Database();
            $db = $database->getConnection();
            $appointment = new Appointment($db);
            
            $success = $appointment->updateStatus($appointment_id, $status, $_SESSION['user_id'], $prescription);
            echo json_encode(['success' => $success]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Invalid data']);
        }
    }
}
?>