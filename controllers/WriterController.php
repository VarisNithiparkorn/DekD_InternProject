<?php
require_once "../models/WriterModel.php";
class UserController {
    private $userModel;
    public function __construct($db) {
        $this->userModel = new WriterModel($db);
    }
    public function getAllWriters() {
        return json_encode($this->userModel->getAllWriters());
    }
    public function getWriterById($id) {
        return json_encode($this->userModel->getWriterById($id));
    }

}
?>