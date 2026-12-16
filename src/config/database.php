<?php

namespace App;

use PDO;
use PDOException;

class Database{
    private static ?PDO $connection = null;

    private static function env(string $key, ?string $default = null): ?string
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($value === false || $value === null || $value === '') {
            return $default;
        }
        return (string) $value;
    }

    public static function connection(): PDO {
        if (self::$connection === null) {
            $host = self::env('DB_HOST', '127.0.0.1');
            $port = self::env('DB_PORT', '3306');
            $db   = self::env('DB_DATABASE', '');
            $user = self::env('DB_USERNAME', '');
            $pass = self::env('DB_PASSWORD', '');
            $charset = self::env('DB_CHARSET', 'utf8mb4');

            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $host,
                $port,
                $db,
                $charset
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_TIMEOUT            => 10,
            ];

            // Some hosted MySQL providers require SSL (TiDB Cloud does).
            // Set DB_SSL_CA to a CA file path, or DB_SSL_REQUIRED=true.
            $sslCa = self::env('DB_SSL_CA');
            $sslRequired = self::env('DB_SSL_REQUIRED');
            $sslEnabled = $sslCa
                || $sslRequired === 'true'
                || $sslRequired === '1'
                || str_contains((string) $host, 'tidbcloud.com');

            if ($sslEnabled) {
                $caPath = null;
                if ($sslCa && is_file($sslCa)) {
                    $caPath = $sslCa;
                } else {
                    $candidates = [
                        '/etc/ssl/certs/ca-certificates.crt',
                        '/etc/pki/tls/certs/ca-bundle.crt',
                        '/etc/pki/ca-trust/extracted/pem/tls-ca-bundle.pem',
                        '/etc/pki/tls/cert.pem',
                        '/etc/ssl/cert.pem',
                        '/var/runtime/ca-cert.pem',
                    ];
                    if (function_exists('openssl_get_cert_locations')) {
                        $loc = openssl_get_cert_locations();
                        foreach (['default_cert_file', 'ini_cafile'] as $k) {
                            if (!empty($loc[$k]) && is_string($loc[$k])) {
                                $candidates[] = $loc[$k];
                            }
                        }
                    }
                    foreach ($candidates as $path) {
                        if (is_file($path)) {
                            $caPath = $path;
                            break;
                        }
                    }
                }

                // For mysqlnd, setting SSL_CA activates TLS. Use the system CA when found.
                if ($caPath && defined('PDO::MYSQL_ATTR_SSL_CA')) {
                    $options[PDO::MYSQL_ATTR_SSL_CA] = $caPath;
                }

                // Disable strict server-cert verification to avoid CA/path mismatches on
                // serverless runtimes. This still uses an encrypted TLS connection.
                if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
                    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
                }

                // If no CA file was found, don't set SSL_CA to a nonexistent path.
                // The VERIFY_SERVER_CERT=false setting above still requests TLS on
                // mysqlnd builds that support it. If TLS still fails, provide DB_SSL_CA.
            }

            try {
                self::$connection = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                error_log('DB connection failed: ' . $e->getMessage());

                $message = 'Database connection failed.';
                if (defined('APP_ENV') && APP_ENV !== 'production') {
                    $message .= ' ' . $e->getMessage();
                }

                throw new \RuntimeException($message, 0, $e);
            }
        }

        return self::$connection;
    }

}
