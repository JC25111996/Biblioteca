<?php
class Libro {
    private $conn;
    private $table_name = "libros";

    public $id;
    public $titulo;
    public $autor_id;
    public $categoria_id;
    public $disponible;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Crear un libro
    public function agregar() {
        $query = "INSERT INTO " . $this->table_name . " SET titulo=:titulo, autor_id=:autor_id, categoria_id=:categoria_id, disponible=:disponible";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":titulo", $this->titulo);
        $stmt->bindParam(":autor_id", $this->autor_id);
        $stmt->bindParam(":categoria_id", $this->categoria_id);
        $stmt->bindParam(":disponible", $this->disponible);

        return $stmt->execute();
    }

    // Buscar libro por título, autor o categoría
    public function buscar($filtro) {
        $query = "SELECT l.id, l.titulo, a.nombre as autor, c.nombre as categoria, l.disponible
                  FROM " . $this->table_name . " l
                  JOIN autores a ON l.autor_id = a.id
                  JOIN categorias c ON l.categoria_id = c.id
                  WHERE l.titulo LIKE :filtro OR a.nombre LIKE :filtro OR c.nombre LIKE :filtro";

        $stmt = $this->conn->prepare($query);
        $search = "%{$filtro}%";
        $stmt->bindParam(":filtro", $search);
        $stmt->execute();

        return $stmt;
    }

    // Actualizar libro
    public function editar() {
        $query = "UPDATE " . $this->table_name . " SET titulo=:titulo, autor_id=:autor_id, categoria_id=:categoria_id, disponible=:disponible WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":titulo", $this->titulo);
        $stmt->bindParam(":autor_id", $this->autor_id);
        $stmt->bindParam(":categoria_id", $this->categoria_id);
        $stmt->bindParam(":disponible", $this->disponible);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    // Eliminar libro
    public function eliminar() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }
}