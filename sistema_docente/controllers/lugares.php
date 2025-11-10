<?php
session_start();
require_once __DIR__ . '/../models/Lugar.php';

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 1) {
    header('Location: ../index.php');
    exit();
}

$lugarModel = new Lugar();

// Procesar POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create') {
        $nombre = $_POST['nombre'] ?? '';
        $obs = $_POST['obs'] ?? '';
        
        try {
            $lugarModel->create($nombre, $obs, $_SESSION['user_id']);
            
            header('Location: ../views/docente/lugares.php');
            exit();
        } catch (PDOException $e) {
            die("Error al crear lugar: " . $e->getMessage());
        }
    } elseif ($action === 'update') {
        $id = $_POST['id'] ?? '';
        $nombre = $_POST['nombre'] ?? '';
        $obs = $_POST['obs'] ?? '';

        try {
            $updated = $lugarModel->update($id, $nombre, $obs, $_SESSION['user_id']);
            header('Location: ../views/docente/lugares.php');
            exit();
        } catch (PDOException $e) {
            die("Error al actualizar lugar: " . $e->getMessage());
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        try {
            $deleted = $lugarModel->softDelete($id, $_SESSION['user_id']);
            header('Location: ../views/docente/lugares.php');
            exit();
        } catch (PDOException $e) {
            die("Error al eliminar lugar: " . $e->getMessage());
        }
    }
}

// Redireccionar en caso de GET u otros métodos
header('Location: ../views/docente/lugares.php');
exit();
?>