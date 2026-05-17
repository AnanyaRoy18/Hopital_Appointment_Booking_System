<?php
class DoctorModel {
    private $conn;

    // This constructor connects the model to the database
    public function __construct($db) {
        $this->conn = $db;
    }

    // ---------------------------------------------------------
    // PREVIOUS METHODS (Needed for viewing doctors & profile)
    // ---------------------------------------------------------

    // Get all approved doctors (Used in Patient Dashboard for the dropdown)
    public function getAllApprovedDoctors() {
        $query = "SELECT d.id, u.name, s.name as specialization, d.consultation_fee, d.experience_years 
                  FROM doctors d 
                  JOIN users u ON d.user_id = u.id 
                  JOIN specializations s ON d.specialization_id = s.id 
                  WHERE d.is_approved = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Get a specific doctor's profile details (Used in Doctor Dashboard)
    public function getDoctorProfile($user_id) {
        $query = "SELECT d.*, u.name, u.email, u.phone, s.name as spec_name 
                  FROM doctors d 
                  JOIN users u ON d.user_id = u.id 
                  LEFT JOIN specializations s ON d.specialization_id = s.id 
                  WHERE d.user_id = ?";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // ---------------------------------------------------------
    // NEW METHODS (For updating profile & adding leave)
    // ---------------------------------------------------------

    public function updateProfile($user_id, $fee, $experience, $license) {
        $query = "UPDATE doctors SET consultation_fee = ?, experience_years = ?, license_number = ? WHERE user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("disi", $fee, $experience, $license, $user_id);
        return $stmt->execute();
    }

    public function addLeaveDate($user_id, $date, $reason) {
        // Get doctor_id first
        $stmt1 = $this->conn->prepare("SELECT id FROM doctors WHERE user_id = ?");
        $stmt1->bind_param("i", $user_id);
        $stmt1->execute();
        $doc_id = $stmt1->get_result()->fetch_assoc()['id'];

        $query = "INSERT INTO leave_dates (doctor_id, leave_date, reason) VALUES (?, ?, ?)";
        $stmt2 = $this->conn->prepare($query);
        $stmt2->bind_param("iss", $doc_id, $date, $reason);
        return $stmt2->execute();
    }

    // Add inside models/DoctorModel.php

    // Fetch all leave dates for a doctor
    public function getLeaveDates($user_id) {
        $query = "SELECT leave_date, reason FROM leave_dates l JOIN doctors d ON l.doctor_id = d.id WHERE d.user_id = ? ORDER BY leave_date ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Check if doctor is on leave (Used by Patient Booking)
    public function isDoctorOnLeave($doctor_id, $date) {
        $query = "SELECT id FROM leave_dates WHERE doctor_id = ? AND leave_date = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("is", $doctor_id, $date);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}
?>