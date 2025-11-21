<?php
require_once 'Database.php';

class TodoModel {
    private $conn;
    private $table = "todos";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT * FROM $this->table ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // UPDATE: Menambah parameter category dan description
    public function add($task, $deadline, $category, $description) {
        $sql = "INSERT INTO $this->table (task, deadline, category, description) 
                VALUES (:task, :deadline, :category, :description)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":task", $task);
        $stmt->bindParam(":deadline", $deadline);
        $stmt->bindParam(":category", $category);
        $stmt->bindParam(":description", $description);
        return $stmt->execute();
    }

    // UPDATE: Menambah parameter category dan description
    public function update($id, $task, $deadline, $category, $description) {
        $sql = "UPDATE $this->table 
                SET task = :task, deadline = :deadline, category = :category, description = :description 
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":task", $task);
        $stmt->bindParam(":deadline", $deadline);
        $stmt->bindParam(":category", $category);
        $stmt->bindParam(":description", $description);
        return $stmt->execute();
    }

    public function complete($id) {
        $sql = "UPDATE $this->table SET is_completed = 1 WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM $this->table WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
?>