<?php
session_start();
require_once __DIR__ . '/../models/User.php';

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 1) {
    header('Location: ../index.php');
    exit();
}

$userModel = new User();

// Procesar acciones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $nombre = $_POST['nombre'] ?? '';
        $email = $_POST['email'] ?? '';
        $contrasena = $_POST['contrasena'] ?? '';
        $lugar_id = !empty($_POST['lugar_id']) ? $_POST['lugar_id'] : null;
        // rol 2 = estudiante
        $created = $userModel->create($nombre, $email, 2, $contrasena, $_SESSION['user_id'], $lugar_id);
        header('Location: ../views/docente/estudiantes.php');
        exit();
    }
    if ($action === 'update') {
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $email = $_POST['email'];
        $lugar_id = !empty($_POST['lugar_id']) ? $_POST['lugar_id'] : null;
        $userModel->update($id, $nombre, $email, 2, $lugar_id);
        header('Location: ../views/docente/estudiantes.php');
        exit();
    }
}

// Procesar acciones GET
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    $action = $_GET['action'];
    if ($action === 'delete' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $userModel->softDelete($id);
        header('Location: ../views/docente/estudiantes.php');
        exit();
    }
}

?>