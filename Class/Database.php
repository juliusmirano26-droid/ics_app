<?php

class Database {
    protected $conn;
    public $lastError = '';

    public function __construct() {
        mysqli_report(MYSQLI_REPORT_OFF);
        $config = [];

        $envPath = __DIR__ . '/../.env';
        if (!file_exists($envPath)) {
            $envPath = __DIR__ . '/../../.env';
        }
        if (file_exists($envPath)) {
            $parsed = @parse_ini_file($envPath);
            if (is_array($parsed)) {
                $config = $parsed;
            }
        }

        $getVal = function (string $key, string $default) use ($config): string {
            if (isset($config[$key]) && $config[$key] !== '') {
                return trim((string)$config[$key]);
            }
            $envVal = getenv($key);
            if ($envVal !== false && $envVal !== '') {
                return trim((string)$envVal);
            }
            if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
                return trim((string)$_ENV[$key]);
            }
            return $default;
        };

        $host = $getVal('DB_HOST', 'localhost');
        $port = (int)$getVal('DB_PORT', '3306');
        $db   = $getVal('DB_NAME', 'defaultdb');
        $user = $getVal('DB_USER', 'root');
        $pass = $getVal('DB_PASSWORD', '');
        $sslMode = strtoupper($getVal('DB_SSL_MODE', 'REQUIRED'));

        try {
            $this->conn = mysqli_init();
            if (!$this->conn) {
                $this->lastError = 'mysqli_init failed';
                $this->conn = null;
                return;
            }

            $this->conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 20);

            $caCertPath = __DIR__ . '/ca.pem';
            $flags = 0;

            if ($sslMode !== 'DISABLE' && $sslMode !== 'DISABLED') {
                $flags = MYSQLI_CLIENT_SSL;

                if (file_exists($caCertPath)) {
                    $this->conn->ssl_set(null, null, $caCertPath, null, null);
                } elseif (defined('MYSQLI_OPT_SSL_VERIFY_SERVER_CERT')) {
                    $this->conn->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, false);
                }
            }

            $connected = @$this->conn->real_connect($host, $user, $pass, $db, $port, null, $flags);
            if (!$connected) {
                $this->lastError = $this->conn->connect_error ?: 'Database connection failed';
                $this->conn = null;
            }
        } catch (\Throwable $e) {
            $this->lastError = $e->getMessage();
            $this->conn = null;
        }
    }

    public function getConnection() {
        return $this->conn;
    }
}