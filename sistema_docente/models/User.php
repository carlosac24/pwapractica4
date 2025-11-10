<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $conn;
    private $table = 'usuarios';

    public function __construct(){
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT u.id, u.nombre, u.email, u.rol, u.lugar_id, l.nombre as sede 
                FROM " . $this->table . " u 
                LEFT JOIN lugares l ON u.lugar_id = l.id 
                WHERE u.usuario_id_eliminacion IS NULL";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEstudiantes() {
        $sql = "SELECT u.id, u.nombre, u.email, u.rol, u.lugar_id, l.nombre as sede 
                FROM " . $this->table . " u 
                LEFT JOIN lugares l ON u.lugar_id = l.id 
                WHERE u.usuario_id_eliminacion IS NULL AND u.rol = 2 
                ORDER BY u.nombre ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($nombre, $email, $rol, $contrasena, $usuario_id_creacion = null, $lugar_id = null) {
        $sql = "INSERT INTO " . $this->table . " (nombre, email, rol, contrasena, lugar_id, usuario_id_creacion, fecha_creacion, hora_creacion) 
                VALUES (:nombre, :email, :rol, :contrasena, :lugar_id, :uid, NOW(), CURTIME())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':rol', $rol);
        $stmt->bindParam(':contrasena', $contrasena);
        $stmt->bindParam(':lugar_id', $lugar_id);
        $stmt->bindParam(':uid', $usuario_id_creacion);
        return $stmt->execute();
    }

    public function update($id, $nombre, $email, $rol, $lugar_id = null) {
        $sql = "UPDATE " . $this->table . " SET nombre = :nombre, email = :email, rol = :rol, lugar_id = :lugar_id, 
                usuario_id_actualizacion = NULL, fecha_actualizacion = NOW(), hora_actualizacion = CURTIME()
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':rol', $rol);
        $stmt->bindParam(':lugar_id', $lugar_id);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function softDelete($id) {
        $sql = "UPDATE " . $this->table . " SET usuario_id_eliminacion = NULL, fecha_eliminacion = NOW(), hora_eliminacion = CURTIME() WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>