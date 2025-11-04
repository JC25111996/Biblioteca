<?php
class Biblioteca {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Registrar préstamo de un libro
    public function prestarLibro($libro_id, $usuario_id) {
        // Verificar disponibilidad
        $query = "SELECT disponible FROM libros WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $libro_id);
        $stmt->execute();
        $libro = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($libro && $libro['disponible']) {
            // Registrar préstamo
            $query = "INSERT INTO prestamos SET libro_id=:libro_id, usuario_id=:usuario_id, fecha_prestamo=NOW()";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":libro_id", $libro_id);
            $stmt->bindParam(":usuario_id", $usuario_id);
            $stmt->execute();

            // Actualizar disponibilidad
            $query = "UPDATE libros SET disponible=0 WHERE id=:id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $libro_id);
            $stmt->execute();

            return true;
        } else {
            return false;
        }
    }
}