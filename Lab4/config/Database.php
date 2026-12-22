<?php

class Database
{
    private string $host = "localhost";
    private string $username = "root";
    private string $password = "";
    private string $database = "vovuphudang_mydb1";

    public function getConnection(): mysqli
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );
        $conn->set_charset("utf8mb4");
        return $conn;
    }
}
