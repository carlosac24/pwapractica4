<?php
require_once __DIR__ . '/../config/database.php';

class Asignatura {
    protected $conn;
    private $table = 'asignaturas';

    public function __construct(){
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function create($nombre, $obs, $userId) {
        $sql = "INSERT INTO " . $this->table . " (nombre, obs";
        $values = "(:nombre, :obs";
        $params = [':nombre' => $nombre, ':obs' => $obs];

        if ($this->columnExists('usuario_id_creacion')) {
            $sql .= ", usuario_id_creacion";
            $values .= ", :uid";
            $params[':uid'] = $userId;
        }
        if ($this->columnExists('fecha_creacion')) {
            $sql .= ", fecha_creacion";
            $values .= ", NOW()";
        }
        if ($this->columnExists('hora_creacion')) {
            $sql .= ", hora_creacion";
            $values .= ", CURTIME()";
        }

        $sql .= ") VALUES " . $values . ")";
        
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        return $stmt->execute();
    }

    public function getAll() {
        $sql = "SELECT id, nombre, obs FROM " . $this->table . " WHERE usuario_id_eliminacion IS NULL";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($id, $nombre, $obs, $userId) {
        // Construir la consulta dinámicamente según columnas disponibles
        $sets = "nombre = :nombre, obs = :obs";
        $bindUid = false;

        if ($this->columnExists('usuario_id_modificacion')) {
            $sets .= ", usuario_id_modificacion = :uid";
            $bindUid = true;
        }
        if ($this->columnExists('fecha_modificacion')) {
            $sets .= ", fecha_modificacion = NOW()";
        }
        if ($this->columnExists('hora_modificacion')) {
            $sets .= ", hora_modificacion = CURTIME()";
        }

        $sql = "UPDATE " . $this->table . " SET " . $sets . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':obs', $obs);
        if ($bindUid) {
            $stmt->bindParam(':uid', $userId);
        }
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function softDelete($id, $userId) {
        // Si existen columnas de eliminación, hacer soft-delete; si no, hacer hard delete
        $hasUid = $this->columnExists('usuario_id_eliminacion');
        $hasFecha = $this->columnExists('fecha_eliminacion');
        $hasHora = $this->columnExists('hora_eliminacion');

        if ($hasUid || $hasFecha || $hasHora) {
            $sets = [];
            if ($hasUid) $sets[] = 'usuario_id_eliminacion = :uid';
            if ($hasFecha) $sets[] = 'fecha_eliminacion = NOW()';
            if ($hasHora) $sets[] = 'hora_eliminacion = CURTIME()';

            $sql = "UPDATE " . $this->table . " SET " . implode(', ', $sets) . " WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            if ($hasUid) $stmt->bindParam(':uid', $userId);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } else {
            $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        }
    }

    /**
     * Comprueba si una columna existe en la tabla actual.
     */
    private function columnExists($columnName) {
        $sql = "SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :col";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':table', $this->table);
        $stmt->bindParam(':col', $columnName);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }
}
?>