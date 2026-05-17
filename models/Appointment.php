<?php
class Appointment {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

   public function getPatientAppointments($user_id) {
        $query = "SELECT a.id, a.appointment_date, a.appointment_time, a.status, a.prescription, 
                         u.name as doctor_name, s.name as spec, d.consultation_fee 
                  FROM appointments a 
                  JOIN patients p ON a.patient_id = p.id 
                  JOIN doctors d ON a.doctor_id = d.id 
                  JOIN users u ON d.user_id = u.id 
                  JOIN specializations s ON d.specialization_id = s.id
                  WHERE p.user_id = ? ORDER BY a.appointment_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

public function getDoctorAppointmentsByDate($user_id, $date) {
        $query = "SELECT a.id, a.appointment_time, a.reason, a.status, u.name as patient_name 
                  FROM appointments a 
                  JOIN doctors d ON a.doctor_id = d.id 
                  JOIN patients p ON a.patient_id = p.id 
                  JOIN users u ON p.user_id = u.id 
                  WHERE d.user_id = ? AND a.appointment_date = ? ORDER BY a.appointment_time ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("is", $user_id, $date);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

  public function updateStatus($appointment_id, $status, $doctor_user_id, $prescription = null) {
        if ($prescription !== null) {
            $query = "UPDATE appointments a JOIN doctors d ON a.doctor_id = d.id 
                      SET a.status = ?, a.prescription = ? WHERE a.id = ? AND d.user_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("ssii", $status, $prescription, $appointment_id, $doctor_user_id);
        } else {
            $query = "UPDATE appointments a JOIN doctors d ON a.doctor_id = d.id 
                      SET a.status = ? WHERE a.id = ? AND d.user_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("sii", $status, $appointment_id, $doctor_user_id);
        }
        return $stmt->execute();
    }

    // Add these inside models/Appointment.php
    
    // For Patient: Actually save the appointment to DB
    public function createAppointment($patient_user_id, $doctor_id, $date, $time) {
        // Find patient_id from user_id
        $stmt = $this->conn->prepare("SELECT id FROM patients WHERE user_id = ?");
        $stmt->bind_param("i", $patient_user_id);
        $stmt->execute();
        $patient_id = $stmt->get_result()->fetch_assoc()['id'];

        $query = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, 'pending')";
        $stmt2 = $this->conn->prepare($query);
        $stmt2->bind_param("iiss", $patient_id, $doctor_id, $date, $time);
        return $stmt2->execute();
    }

    // For Patient: Cancel appointment
    public function cancelAppointment($appointment_id, $patient_user_id) {
        $query = "UPDATE appointments a JOIN patients p ON a.patient_id = p.id 
                  SET a.status = 'cancelled' WHERE a.id = ? AND p.user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $appointment_id, $patient_user_id);
        return $stmt->execute();
    }

    // For Doctor: Calculate Earnings
    public function getDoctorEarnings($doctor_user_id) {
        $query = "SELECT COUNT(a.id) as completed_count, SUM(d.consultation_fee) as total_earnings 
                  FROM appointments a 
                  JOIN doctors d ON a.doctor_id = d.id 
                  WHERE d.user_id = ? AND a.status = 'completed'";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $doctor_user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>