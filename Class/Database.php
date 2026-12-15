<?php

class Database {
    protected $conn;

    public function __construct() {
        $config = [];

        // Check local .env first if present; otherwise fall back to environment variables (e.g., Render)
        $envPath = __DIR__ . '/../../.env';
        if (file_exists($envPath)) {
            $parsed = parse_ini_file($envPath);
            if (is_array($parsed)) {
                $config = $parsed;
            }
        }

        $getVal = function (string $key, string $default) use ($config): string {
            if (isset($config[$key]) && $config[$key] !== '') {
                return (string)$config[$key];
            }
            $envVal = getenv($key);
            if ($envVal !== false && $envVal !== '') {
                return (string)$envVal;
            }
            if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
                return (string)$_ENV[$key];
            }
            return $default;
        };

        $host = $getVal('DB_HOST', 'localhost');
        $port = (int)$getVal('DB_PORT', '3306');
        $db   = $getVal('DB_NAME', 'defaultdb');
        $user = $getVal('DB_USER', 'root');
        $pass = $getVal('DB_PASSWORD', '');

        $this->conn = mysqli_init();
        if (!$this->conn) {
            $this->conn = null;
            return;
        }

        $caCertPath = __DIR__ . '/ca.pem';
        $flags = 0;

        if (file_exists($caCertPath)) {
            $this->conn->ssl_set(null, null, $caCertPath, null, null);
            $flags = MYSQLI_CLIENT_SSL;
        }

        $connected = @$this->conn->real_connect($host, $user, $pass, $db, $port, null, $flags);
        if (!$connected) {
            $this->conn = null;
        }
    }

    public function getConnection() {
        return $this->conn;
    }
}