<?php
require_once 'models/Appointment.php';

class PatientController {
    public function __construct() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
            header("Location: index.php");
            exit;
        }
    }



    public function dashboard() {
        $database = new Database();
        $db = $database->getConnection();
        $appointment = new Appointment($db);
        
        // NEW: Load DoctorModel to get doctors for the dropdown
        require_once 'models/DoctorModel.php';
        $docModel = new DoctorModel($db);
        $doctors = $docModel->getAllApprovedDoctors();

        $appointments = $appointment->getPatientAppointments($_SESSION['user_id']);
        require_once 'views/patient/dashboard.php';
    }

 // Add these methods inside PatientController class

    public function profile() {
        $database = new Database();
        require_once 'models/PatientModel.php';
        $patientModel = new PatientModel($database->getConnection());
        
        $profile = $patientModel->getProfile($_SESSION['user_id']);
        require_once 'views/patient/profile.php';
    }

    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            require_once 'models/PatientModel.php';
            $patientModel = new PatientModel($database->getConnection());
            
            $patientModel->updateProfile(
                $_SESSION['user_id'], $_POST['name'], $_POST['phone'], 
                $_POST['address'], $_POST['emergency_name'], $_POST['emergency_phone']
            );
            $_SESSION['name'] = $_POST['name']; // Update session name
            header("Location: index.php?route=patient_profile&msg=updated");
        }
    }

    public function bookAppointment() {
        $data = json_decode(file_get_contents('php://input'), true);
        if(isset($data['doctor_id']) && isset($data['date']) && isset($data['time'])) {
            $database = new Database();
            $db = $database->getConnection();
            
            // Check for Leave
            require_once 'models/DoctorModel.php';
            $docModel = new DoctorModel($db);
            if ($docModel->isDoctorOnLeave($data['doctor_id'], $data['date'])) {
                echo json_encode(['success' => false, 'error' => 'Doctor is on leave on this date. Please choose another date.']);
                return;
            }

            $appointment = new Appointment($db);
            $success = $appointment->createAppointment($_SESSION['user_id'], $data['doctor_id'], $data['date'], $data['time']);
            echo json_encode(['success' => $success]);
        }
    }

    // NEW: Handle AJAX Cancel
    public function cancelAppointment() {
        $data = json_decode(file_get_contents('php://input'), true);
        if(isset($data['id'])) {
            $database = new Database();
            $appointment = new Appointment($database->getConnection());
            $success = $appointment->cancelAppointment($data['id'], $_SESSION['user_id']);
            echo json_encode(['success' => $success]);
        }
    }

    public function getAvailableSlots() {
        // AJAX Endpoint returning JSON
        header('Content-Type: application/json');
        $date = $_GET['date'] ?? null;
        $doc_id = $_GET['doctor_id'] ?? null;

        if (!$date || !$doc_id) {
            echo json_encode(['error' => 'Missing parameters']);
            return;
        }

        // Mocking slots for demonstration logic. 
        // In a full build, this queries `doctor_availability` and filters out booked `appointments`.
        $slots = ['09:00 AM', '10:00 AM', '11:30 AM', '02:00 PM', '04:00 PM'];
        
        echo json_encode(['slots' => $slots]);
    }
}
?>