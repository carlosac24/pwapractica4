<?php
require_once __DIR__ . '/../config/database.php';

class Nota {
    private $conn;
    private $table = 'notas';

    public function __construct(){
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function create($asignatura_id, $usuario_id, $parcial, $teoria, $practica, $usuario_creacion = null) {
        $sql = "INSERT INTO " . $this->table . " (asignatura_id, usuario_id, parcial, teoria, practica, obs, usuario_id_creacion, fecha_creacion, hora_creacion) 
                VALUES (:aid, :uid, :parcial, :teoria, :practica, NULL, :ucre, NOW(), CURTIME())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':aid', $asignatura_id);
        $stmt->bindParam(':uid', $usuario_id);
        $stmt->bindParam(':parcial', $parcial);
        $stmt->bindParam(':teoria', $teoria);
        $stmt->bindParam(':practica', $practica);
        $stmt->bindParam(':ucre', $usuario_creacion);
        return $stmt->execute();
    }

    public function getByStudent($usuario_id) {
        $sql = "SELECT n.*, a.nombre as asignatura_nombre FROM " . $this->table . " n 
                LEFT JOIN asignaturas a ON n.asignatura_id = a.id
                WHERE n.usuario_id = :uid AND n.usuario_id_eliminacion IS NULL";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':uid', $usuario_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll() {
        $sql = "SELECT n.*, a.nombre as asignatura_nombre, u.nombre as estudiante_nombre FROM " . $this->table . " n 
                LEFT JOIN asignaturas a ON n.asignatura_id = a.id
                LEFT JOIN usuarios u ON n.usuario_id = u.id
                WHERE n.usuario_id_eliminacion IS NULL";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>