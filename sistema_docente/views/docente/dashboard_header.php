<?php
// Pequeña cabecera para las vistas del docente
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Sistema de Calificaciones</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" href="estudiantes.php">Estudiantes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="asignaturas.php">Asignaturas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="notas.php">Calificaciones</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="lugares.php">Lugares</a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="../../controllers/logout.php">Cerrar Sesión</a>
                </li>
            </ul>
        </div>
    </div>
</nav>