<?php
namespace Classes;

use Classes\Database;
use PDO;

class QnA extends Database {
    protected $connection;

    public function __construct() {
        
        $this->connect();
        $this->connection = $this->getConnection();
    }

    public function getQuestions() {
        $sql = "SELECT * FROM `qna`";
        $statement = $this->connection->prepare($sql);
        
        try {
            $statement->execute();
            http_response_code(200);
            
            return $statement->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $exception) {
            http_response_code(500);
            return [];
        }
    }
}