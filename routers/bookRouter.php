<?php
    require_once "../controllers/BookControllers.php";
    require_once "../configs/Database.php";
    header("Access-Control-Allow-Origin: http://localhost:5173");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE,PATCH, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type");
    header("Content-Type: application/json");
    $bookController = new BookController($conn);
    // Define your routes here
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            http_response_code(200);
            echo $bookController->getBookById($id);
        } elseif (isset($_GET['status']) && $_GET['status'] === 'reading') {
            http_response_code(200);
            echo $bookController->getAllMarkedBooks();
        }else{
            http_response_code(200);
            echo $bookController->getAllBooks();
        }
    }elseif ($_SERVER['REQUEST_METHOD'] === 'PATCH') {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $data = file_get_contents("php://input");
            http_response_code(204);
            echo $bookController->updateBookById($id, $data);
        }
    }
?>