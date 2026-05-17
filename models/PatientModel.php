<?php
class PatientModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getProfile($user_id) {
        $query = "SELECT u.name, u.email, u.phone, p.date_of_birth, p.gender, p.blood_group, p.address, p.emergency_contact_name, p.emergency_contact_phone 
                  FROM users u JOIN patients p ON u.id = p.user_id WHERE u.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateProfile($user_id, $name, $phone, $address, $em_name, $em_phone) {
        $q1 = "UPDATE users SET name = ?, phone = ? WHERE id = ?";
        $s1 = $this->conn->prepare($q1);
        $s1->bind_param("ssi", $name, $phone, $user_id);
        $s1->execute();

        $q2 = "UPDATE patients SET address = ?, emergency_contact_name = ?, emergency_contact_phone = ? WHERE user_id = ?";
        $s2 = $this->conn->prepare($q2);
        $s2->bind_param("sssi", $address, $em_name, $em_phone, $user_id);
        return $s2->execute();
    }
}
?>