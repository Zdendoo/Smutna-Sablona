<?php
namespace Classes;

use PDO;
use PDOException;

class Database {
    protected $connection;

    public function connect() {
        $config = require(__ROOT__ . '/config.php'); 

        try {
            $this->connection = new PDO(
                "mysql:host=" . $config['hostname'] . ";dbname=" . $config['dbname'] . ";charset=utf8",
                $config['username'],
                $config['password']
            );
            
            
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ATTR_ERRMODE_EXCEPTION);
            
        } catch (PDOException $e) {
            die("Chyba pripojenia k databáze: " . $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->connection;
    }
}