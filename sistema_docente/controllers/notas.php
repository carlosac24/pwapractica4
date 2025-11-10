<?php
session_start();
require_once __DIR__ . '/../models/Nota.php';
require_once __DIR__ . '/../models/Asignatura.php';
require_once __DIR__ . '/../models/User.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

$notaModel = new Nota();
 $asignaturaModel = new Asignatura();
 $userModel = new User();

// Procesar POST para crear nota (docente)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $asignatura_id = $_POST['asignatura_id'];
        $usuario_id = $_POST['usuario_id'];
        $parcial = $_POST['parcial'];
        $teoria = $_POST['teoria'];
        $practica = $_POST['practica'];
        $notaModel->create($asignatura_id, $usuario_id, $parcial, $teoria, $practica, $_SESSION['user_id']);
        header('Location: ../views/docente/notas.php');
        exit();
    }
}

// Si docente: ver todas; si estudiante: ver propias
if ($_SESSION['rol'] == 1) {
    $notas = $notaModel->getAll();
} else {
    $notas = $notaModel->getByStudent($_SESSION['user_id']);
}

?>