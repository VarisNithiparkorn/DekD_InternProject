<?php
    class BookModel{
        private $conn;
        private $table = 'books';
        public function __construct($db){
            $this->conn = $db;
        }

        public function getAllBooks(){
            $query = "SELECT * FROM $this->table";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        public function getBookById($id){
            $query = "SELECT * FROM $this->table WHERE bookId = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function updateBookById($id, $data)  {
            $markChapter = $data['markChapter'];
            $query = "UPDATE $this->table SET markChapter = :markChapter WHERE bookId = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':markChapter', $markChapter);
            return $stmt->execute();
        }
        public function getMyMarkedBook(){
            $query = "SELECT * FROM $this->table WHERE markChapter IS NOT NULL";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
}
?>