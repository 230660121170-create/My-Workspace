<?php
require_once 'TodoModel.php';

class TodoController {
    private $model;

    public function __construct() {
        $this->model = new TodoModel();
    }

    public function index() {
        return $this->model->getAll();
    }

    // UPDATE: Tambah category & description
    public function add($task, $deadline, $category, $description) {
        if ($deadline === '') $deadline = null;
        return $this->model->add($task, $deadline, $category, $description);
    }

    // UPDATE: Tambah category & description
    public function update($id, $task, $deadline, $category, $description) {
        if ($deadline === '') $deadline = null;
        return $this->model->update($id, $task, $deadline, $category, $description);
    }

    public function complete($id) {
        return $this->model->complete($id);
    }

    public function delete($id) {
        return $this->model->delete($id);
    }
}
?>