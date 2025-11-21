<?php
require_once 'TodoController.php';

$controller = new TodoController();
$action = $_GET['action'] ?? null;

if ($action === 'add') {
    $task = $_POST['task'] ?? '';
    $deadline = $_POST['deadline'] ?? null;
    // Tangkap input baru
    $category = $_POST['category'] ?? 'Teori';
    $description = $_POST['description'] ?? '';

    if ($task !== '') {
        $controller->add($task, $deadline, $category, $description);
    }
    header("Location: index.php");
    exit;
}

if ($action === 'update') {
    $id = $_POST['id'] ?? null;
    $task = $_POST['task'] ?? '';
    $deadline = $_POST['deadline'] ?? null;
    // Tangkap input baru untuk update
    $category = $_POST['category'] ?? 'Teori';
    $description = $_POST['description'] ?? '';

    if ($id && $task !== '') {
        $controller->update($id, $task, $deadline, $category, $description);
    }
    header("Location: index.php");
    exit;
}

if ($action === 'complete') {
    $id = $_GET['id'] ?? 0;
    $controller->complete($id);
    header("Location: index.php");
    exit;
}

if ($action === 'delete') {
    $id = $_GET['id'] ?? 0;
    $controller->delete($id);
    header("Location: index.php");
    exit;
}

$todos = $controller->index();
require 'view/view/listTodos.php';
?>