<?php
class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }


    public function register_patient($name, $email, $password, $phone, $dob, $gender, $blood_group) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        // 1. Insert into users table
        $query1 = "INSERT INTO users (name, email, password_hash, phone, role) VALUES (?, ?, ?, ?, 'patient')";
        $stmt1 = $this->conn->prepare($query1);
        $stmt1->bind_param("ssss", $name, $email, $hash, $phone);
        
        if ($stmt1->execute()) {
            $user_id = $stmt1->insert_id; // Get the newly created user ID
            
            // 2. Insert into patients table
            $query2 = "INSERT INTO patients (user_id, date_of_birth, gender, blood_group) VALUES (?, ?, ?, ?)";
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->bind_param("isss", $user_id, $dob, $gender, $blood_group);
            return $stmt2->execute();
        }
        return false;
    }

    public function login($email, $password) {
        $query = "SELECT id, name, email, password_hash, role FROM users WHERE email = ? AND is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password_hash'])) {
                return $row;
            }
        }
        return false;
    }
}
?>