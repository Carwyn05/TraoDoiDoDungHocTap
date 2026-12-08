<?php

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $host = DB_HOST;
            $port = '';

            if (str_contains($host, ':')) {
                [$host, $port] = explode(':', $host, 2);
            }

            $dsn = "mysql:host=" . $host
                . ($port !== '' ? ";port=" . $port : "")
                . ";dbname=" . DB_NAME
                . ";charset=" . DB_CHARSET;

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false, // Chống SQL Injection tuyệt đối (NFR-01)
            ];
            self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
        }
        return self::$instance;
    }
}