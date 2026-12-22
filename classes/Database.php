<?php
class Database
{
    private $host = 'localhost';
    private $dbName = 'study_rooms';
    private $username = 'root';
    private $password = '';

    public function connect()
    {
        $pdo = new PDO("mysql:host=$this->host;dbname=$this->dbName;charset=utf8mb4", $this->username, $this->password);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    }
}
