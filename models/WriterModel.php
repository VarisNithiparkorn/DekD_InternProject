<?php
class WriterModel {
    private $conn;
    private $table = 'writers';
    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllWriters(){
        $stmt = $this->conn->prepare("select * from $this->table");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getWriterById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM writers WHERE writerId = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
}
?>