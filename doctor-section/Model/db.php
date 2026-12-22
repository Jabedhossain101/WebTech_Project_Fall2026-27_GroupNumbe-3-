<?php

class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "doctor_panel";
    private $conn;

    // object banalei database connect hoy
    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->conn->connect_error)
            {
                die("Database Connection Failed".$this->conn->connect_error);
            }
        $this->conn->set_charset("utf8mb4");
    }

    // kaj sesh hole connection bondho hoy
    public function __destruct()
    {
        if($this->conn)
            {
                $this->conn->close();
            }
    }

    // ---------- Register / Login ----------

    public function userExist($username, $email)
    {
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function createUser($name, $phone, $email, $username, $password, $department)
    {
        // password ke hash kore rakhi
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, phone, email, username, password, department) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssss", $name, $phone, $email, $username, $hash, $department);
        $done = $stmt->execute();
        $stmt->close();
        return $done;
    }

    public function loginUser($username, $password)
    {
        $sql = "SELECT password FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        // username pawa gele password milay dekhi
        if($row && password_verify($password, $row["password"]))
            {
                return true;
            }
        return false;
    }

    // ---------- Dashboard ----------

    public function countAppointments()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM appointments");
        return $result->fetch_assoc()["total"];
    }

    public function countPatients()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM patients");
        return $result->fetch_assoc()["total"];
    }

    public function countPending()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM appointments WHERE status = 'Pending'");
        return $result->fetch_assoc()["total"];
    }

    public function recentAppointments()
    {
        $sql = "SELECT a.patient_id, p.name, a.appointment_date, a.appointment_time, a.status
                FROM appointments a
                JOIN patients p ON a.patient_id = p.patient_id
                ORDER BY a.appointment_date DESC, a.id DESC
                LIMIT 5";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // ---------- Appointments ----------

    public function getAppointments()
    {
        $sql = "SELECT a.id, a.patient_id, p.name, a.appointment_date, a.appointment_time, a.reason, a.status
                FROM appointments a
                JOIN patients p ON a.patient_id = p.patient_id
                ORDER BY a.appointment_date, a.id";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function updateStatus($id, $status)
    {
        // shudhu Pending appointment change hobe
        $sql = "UPDATE appointments SET status = ? WHERE id = ? AND status = 'Pending'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $changed = $stmt->affected_rows > 0;
        $stmt->close();
        return $changed;
    }

    // ---------- Patients ----------

    public function searchPatients($search)
    {
        $like = "%" . $search . "%";
        $sql = "SELECT * FROM patients WHERE name LIKE ? OR patient_id LIKE ? ORDER BY patient_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }
}

?>
