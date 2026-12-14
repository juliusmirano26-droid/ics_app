<?php
class Database {
    protected $conn;

    public function __construct() {
        mysqli_report(MYSQLI_REPORT_OFF);

        $envPath = __DIR__ . "/../.env";
        if (file_exists($envPath)) {
            $env = @parse_ini_file($envPath, false, INI_SCANNER_RAW);
            if ($env === false) {
                $env = [];
            }
        } else {
            http_response_code(500);
            die(json_encode(["status" => "error", "message" => ".env file not found at " . $envPath]));
        }

        $host = trim($env['DB_HOST'] ?? 'localhost', " \t\n\r\0\x0B\"'");
        $port = (int)trim($env['DB_PORT'] ?? '10026', " \t\n\r\0\x0B\"'");
        $db   = trim($env['DB_NAME'] ?? 'defaultdb', " \t\n\r\0\x0B\"'");
        $user = trim($env['DB_USER'] ?? 'avnadmin', " \t\n\r\0\x0B\"'");
        $pass = trim($env['DB_PASSWORD'] ?? '', " \t\n\r\0\x0B\"'");

        $this->conn = mysqli_init();
        if (!$this->conn) {
            http_response_code(500);
            die(json_encode(["status" => "error", "message" => "Failed to initialize mysqli"]));
        }

        $caCertPath = __DIR__ . '/ca.pem';
        $connected = false;

        try {
            if (file_exists($caCertPath)) {
                $this->conn->ssl_set(NULL, NULL, $caCertPath, NULL, NULL);
                $connected = @$this->conn->real_connect($host, $user, $pass, $db, $port, NULL, MYSQLI_CLIENT_SSL);
            } else {
                $connected = @$this->conn->real_connect($host, $user, $pass, $db, $port);
            }
        } catch (Throwable $e) {
            http_response_code(500);
            die(json_encode(["status" => "error", "message" => "Connection exception: " . $e->getMessage()]));
        }

        if (!$connected || $this->conn->connect_errno) {
            http_response_code(500);
            die(json_encode([
                "status" => "error",
                "message" => "Connection failed: " . $this->conn->connect_error
            ]));
        }
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>