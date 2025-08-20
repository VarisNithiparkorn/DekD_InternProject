<?php
require_once "../controllers/WriterController.php";
require_once "../configs/Database.php";

// CORS headers
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // เพิ่ม Authorization ถ้ามี
header("Content-Type: application/json");

// ตอบ preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204); // No Content
    exit();
}

$userController = new UserController($conn);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        http_response_code(200);
        echo $userController->getWriterById($id);
    } else {
        http_response_code(200);
        echo $userController->getAllWriters();
    }
} else {
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed"]);
}
?>