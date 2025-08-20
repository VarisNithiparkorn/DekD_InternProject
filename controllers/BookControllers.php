<?php
    require_once "../models/BookModel.php";
    class BookController{
        private $bookModel;

        public function __construct($bookModel){
            $this->bookModel = new BookModel($bookModel);
        }

        public function getAllBooks(){
            return json_encode($this->bookModel->getAllBooks());
        }
        public function getBookById($id){
            return json_encode($this->bookModel->getBookById($id));
        }
        public function updateBookById($id, $data){
            $data = json_decode($data,true);
            $this->bookModel->updateBookById($id, $data);
            return json_encode($this->bookModel->getBookById($id));
        }
        public function getAllMarkedBooks(){
            return json_encode($this->bookModel->getMyMarkedBook());
        }
    }
?>