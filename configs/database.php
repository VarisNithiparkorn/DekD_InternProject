<?php
$host = 'localhost';
$username = 'root';
$password = 'YingRyuRay555';
$database = 'dekd_novel';
$dns = "mysql:host=$host;dbname=$database";
try {
 $conn = new PDO($dns,$username,$password);
 $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>