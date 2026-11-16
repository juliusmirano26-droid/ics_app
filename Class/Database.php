<?php
class Database {
    protected $conn;

    public function __construct() {
        $envPath = __DIR__ . "/../.env";
        if (file_exists($envPath)) {
            $env = parse_ini_file($envPath);
        } else {
            die(json_encode(["status" => "error", "message" => ".env file not found at " . $envPath]));
        }

        $host = $env['DB_HOST'] ?? 'localhost';
        $port = $env['DB_PORT'] ?? 3306;
        $db = $env['DB_NAME'] ?? 'defaultdb';
        $user = $env['DB_USER'] ?? 'root';
        $pass = $env['DB_PASSWORD'] ?? '';

        $this->conn = mysqli_init();
        
        $caCertPath = __DIR__ . '/ca.pem';
        if (file_exists($caCertPath)) {
            $this->conn->ssl_set(NULL, NULL, $caCertPath, NULL, NULL);
            $this->conn->real_connect($host, $user, $pass, $db, (int)$port, NULL, MYSQLI_CLIENT_SSL);
        } else {
            $this->conn->real_connect($host, $user, $pass, $db, (int)$port);
        }

        if ($this->conn->connect_error) {
            die(json_encode(["status" => "error", "message" => "Connection failed: " . $this->conn->connect_error]));
        }
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>