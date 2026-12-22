<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "my_work";
    private $conn;

    // Database Connection
    public function __construct()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname
        );

        if($this->conn->connect_error)
        {
            die("Database Connection Failed: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
    }

    // Close Database Connection
    public function __destruct()
    {
        if($this->conn)
        {
            $this->conn->close();
        }
    }

    // Check whether Email or Phone already exists
    public function patientExist($email, $phone)
    {
        $sql = "SELECT id FROM patients
                WHERE email = ? OR phone = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $email, $phone);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows > 0;

        $stmt->close();

        return $exist;
    }

    // Check Email Availability (AJAX)
    public function emailExist($email)
    {
        $sql = "SELECT id FROM patients WHERE email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows > 0;

        $stmt->close();

        return $exist;
    }

    // Check Phone Availability (AJAX)
    public function phoneExist($phone)
    {
        $sql = "SELECT id FROM patients WHERE phone = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows > 0;

        $stmt->close();

        return $exist;
    }

    // Create New Patient
    public function createPatient($name, $age, $email, $phone, $gender, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO patients
                (patient_name, age, email, phone, gender, password)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "sissss",
            $name,
            $age,
            $email,
            $phone,
            $gender,
            $hashpassword
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    // Login Patient
    public function loginPatient($email, $password)
    {
        $sql = "SELECT id, patient_name, email, password
                FROM patients
                WHERE email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $patient = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if($patient && password_verify($password, $patient["password"]))
        {
            return $patient;
        }

        return null;
    }

    // Check whether Patient ID exists
    public function patientIdExist($patientId)
    {
        $sql = "SELECT id FROM patients WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $patientId);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows > 0;

        $stmt->close();

        return $exist;
    }

    // Save Appointment Information
    public function createAppointment(
        $patientId,
        $name,
        $age,
        $bloodGroup,
        $doctor,
        $department,
        $date,
        $time,
        $reason
    )
    {
        $sql = "INSERT INTO appointments
                (
                    patient_id,
                    patient_name,
                    patient_age,
                    blood_group,
                    doctor,
                    department,
                    appointment_date,
                    appointment_time,
                    reason
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if(!$stmt)
        {
            die("Prepare Error: " . $this->conn->error);
        }

        $stmt->bind_param(
            "isissssss",
            $patientId,
            $name,
            $age,
            $bloodGroup,
            $doctor,
            $department,
            $date,
            $time,
            $reason
        );

        if(!$stmt->execute())
        {
            die("Insert Error: " . $stmt->error);
        }

        $stmt->close();

        return true;
    }

    // Get All Appointments of a Patient
    public function getPatientAppointments($patientId)
    {
        $sql = "SELECT
                    id,
                    doctor,
                    department,
                    appointment_date,
                    appointment_time,
                    status
                FROM appointments
                WHERE patient_id = ?
                ORDER BY appointment_date DESC, appointment_time DESC";

        $stmt = $this->conn->prepare($sql);

        if(!$stmt)
        {
            die("Prepare Error: " . $this->conn->error);
        }

        $stmt->bind_param("i", $patientId);
        $stmt->execute();

        $appointments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $appointments;
    }

    // Cancel Patient Appointment
    public function cancelAppointment($appointmentId, $patientId)
    {
        $sql = "UPDATE appointments
                SET status = 'Cancelled'
                WHERE id = ?
                AND patient_id = ?
                AND status IN ('Pending', 'Confirmed')";

        $stmt = $this->conn->prepare($sql);

        if(!$stmt)
        {
            die("Prepare Error: " . $this->conn->error);
        }

        $stmt->bind_param("ii", $appointmentId, $patientId);

        $success = $stmt->execute();
        $updated = $stmt->affected_rows > 0;

        $stmt->close();

        return $success && $updated;
    }

    // Get Patient Prescriptions with Appointment Information
    public function getPatientPrescriptions($patientId)
    {
        $sql = "SELECT
                    a.id,
                    p.id AS prescription_id,
                    a.doctor AS doctor_name,
                    a.department,
                    a.appointment_date AS prescription_date,
                    p.medicines,
                    p.instructions
                FROM appointments a
                LEFT JOIN prescriptions p
                    ON a.id = p.appointment_id
                    AND a.patient_id = p.patient_id
                WHERE a.patient_id = ?
                ORDER BY a.appointment_date DESC";

        $stmt = $this->conn->prepare($sql);

        if(!$stmt)
        {
            die("Prepare Error: " . $this->conn->error);
        }

        $stmt->bind_param("i", $patientId);
        $stmt->execute();

        $prescriptions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $prescriptions;
    }

    // Get Patient Profile Information
    public function getPatientProfile($patientId)
    {
        $sql = "SELECT
                    id,
                    patient_name,
                    age,
                    date_of_birth,
                    email,
                    phone,
                    gender,
                    address
                FROM patients
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        if(!$stmt)
        {
            die("Prepare Error: " . $this->conn->error);
        }

        $stmt->bind_param("i", $patientId);
        $stmt->execute();

        $patient = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        return $patient;
    }
}
?>