<?php

class NurseDatabase
{
    public function nurseIdExists($nurseId)
{
    $sql = "SELECT id FROM nurses WHERE nurse_id = ?";

    $stmt = $this->connection->prepare($sql);

    $stmt->bind_param("s", $nurseId);

    $stmt->execute();

    $stmt->store_result();

    $exists = $stmt->num_rows > 0;

    $stmt->close();

    return $exists;
}
    protected $connection;

    public function __construct()
    {
        // Match these values to the MySQL settings in your local XAMPP.
        $host = "127.0.0.1";
        $username = "root";
        $password = "";
        $database = "webtech_medi_lab02";
        $port = 3306;

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->connection = new mysqli($host, $username, $password, $database, $port);
        $this->connection->set_charset("utf8mb4");
    }

    public function registerNurse($name, $nurseId, $email, $password)
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO nurses (full_name, nurse_id, email, password_hash) VALUES (?, ?, ?, ?)";
        $statement = $this->connection->prepare($sql);
        $statement->bind_param("ssss", $name, $nurseId, $email, $passwordHash);
        $statement->execute();
        $statement->close();
    }

    public function loginNurse($email, $password)
    {
        $sql = "SELECT id, full_name, password_hash FROM nurses WHERE email = ?";
        $statement = $this->connection->prepare($sql);
        $statement->bind_param("s", $email);
        $statement->execute();
        $nurse = $statement->get_result()->fetch_assoc();
        $statement->close();

        if (!$nurse || !password_verify($password, $nurse["password_hash"])) {
            return null;
        }

        return ["id" => $nurse["id"], "name" => $nurse["full_name"]];
    }
}
