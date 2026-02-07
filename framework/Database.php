<?php

class Database
{
    private $connection;
    private $statement;

    public function __construct()
    {
        $host = 'localhost';
        $dbname = 'WEBPHP';
        $user = 'root';
        $password = '';
        $charset = 'utf8mb4';

        $dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

        $this->connection = new PDO(
            $dsn,
            $user,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }

    public function query($sql, $params = [])
    {
        $this->statement = $this->connection->prepare($sql);
        $this->statement->execute($params);
        return $this;
    }

    public function get()
    {
        return $this->statement->fetchAll();
    }

    public function firstOrFail()
    {
        $result = $this->statement->fetch();
        if (!$result) {
            http_response_code(404);
            die('404 Not Found');
        }
        return $result;
    }
}
