<?php
session_start();
require_once __DIR__ . '/../models/Asignatura.php';

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 1) {
    header('Location: ../index.php');
    exit();
}

$asignaturaModel = new Asignatura();

// Procesar POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create') {
        $nombre = $_POST['nombre'] ?? '';
        $obs = $_POST['obs'] ?? '';
        
        try {
            $asignaturaModel->create($nombre, $obs, $_SESSION['user_id']);
            
            header('Location: ../views/docente/asignaturas.php');
            exit();
        } catch (PDOException $e) {
            die("Error al crear asignatura: " . $e->getMessage());
        }
    } elseif ($action === 'update') {
        $id = $_POST['id'] ?? '';
        $nombre = $_POST['nombre'] ?? '';
        $obs = $_POST['obs'] ?? '';

        try {
            $updated = $asignaturaModel->update($id, $nombre, $obs, $_SESSION['user_id']);
            header('Location: ../views/docente/asignaturas.php');
            exit();
        } catch (PDOException $e) {
            die("Error al actualizar asignatura: " . $e->getMessage());
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        try {
            $deleted = $asignaturaModel->softDelete($id, $_SESSION['user_id']);
            header('Location: ../views/docente/asignaturas.php');
            exit();
        } catch (PDOException $e) {
            die("Error al eliminar asignatura: " . $e->getMessage());
        }
    }
}

// Redireccionar en caso de GET u otros métodos
header('Location: ../views/docente/asignaturas.php');
exit();
?>