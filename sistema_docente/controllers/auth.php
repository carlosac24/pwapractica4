<?php
session_start();
require_once '../config/database.php';

class Auth {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function login($email, $password) {
        try {
            $query = "SELECT id, nombre, email, rol, contrasena FROM usuarios 
                     WHERE email = :email AND contrasena = :password 
                     AND usuario_id_eliminacion IS NULL";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":password", $password);
            $stmt->execute();

            if($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['nombre'] = $row['nombre'];
                $_SESSION['rol'] = $row['rol'];
                
                return ['success' => true, 'rol' => $row['rol']];
            }
            return ['success' => false, 'message' => 'Credenciales inválidas'];
        } catch(PDOException $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}

// Procesar el formulario de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new Auth();
    $result = $auth->login($_POST['email'], $_POST['password']);
    
    if ($result['success']) {
        if ($result['rol'] == 1) { // Docente
            header('Location: ../views/docente/dashboard.php');
        } else { // Estudiante
            header('Location: ../views/estudiante/dashboard.php');
        }
    } else {
        header('Location: ../index.php?error=1');
    }
}
?>