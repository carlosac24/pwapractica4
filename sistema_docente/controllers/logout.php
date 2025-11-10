<?php
session_start();
// Cerrar sesión y redirigir al login
$_SESSION = [];
session_destroy();
header('Location: ../index.php');
exit();
?>