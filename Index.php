<?php
// Cargar clases
require_once "config/Database.php";
require_once "classes/Libro.php";
require_once "classes/Biblioteca.php";

// Conexión a la base de datos
$database = new Database();
$db = $database->getConnection();

// Instancias
$libro = new Libro($db);
$biblioteca = new Biblioteca($db);

// --- AGREGAR UN LIBRO ---
if (isset($_POST['agregar'])) {
    $libro->titulo = $_POST['titulo'];
    $libro->autor_id = $_POST['autor_id'];
    $libro->categoria_id = $_POST['categoria_id'];
    $libro->disponible = 1;
    
    if ($libro->agregar()) {
        echo "<p>Libro agregado correctamente.</p>";
    } else {
        echo "<p>Error al agregar el libro.</p>";
    }
}

// --- BUSCAR LIBROS ---
$buscar_resultado = [];
if (isset($_POST['buscar'])) {
    $buscar_resultado = $libro->buscar($_POST['filtro'])->fetchAll(PDO::FETCH_ASSOC);
}

// --- PRESTAR LIBRO ---
if (isset($_POST['prestar'])) {
    $libro_id = $_POST['libro_id'];
    $usuario_id = $_POST['usuario_id'];

    if ($biblioteca->prestarLibro($libro_id, $usuario_id)) {
        echo "<p>Préstamo registrado correctamente.</p>";
    } else {
        echo "<p>El libro no está disponible.</p>";
    }
}
?>

<h2>Agregar libro</h2>
<form method="POST">
    Título: <input type="text" name="titulo" required>
    Autor (ID): <input type="number" name="autor_id" required>
    Categoría (ID): <input type="number" name="categoria_id" required>
    <button type="submit" name="agregar">Agregar</button>
</form>

<h2>Buscar libro</h2>
<form method="POST">
    Título / Autor / Categoría: <input type="text" name="filtro" required>
    <button type="submit" name="buscar">Buscar</button>
</form>

<?php if (!empty($buscar_resultado)): ?>
    <h3>Resultados:</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Autor</th>
            <th>Categoría</th>
            <th>Disponible</th>
        </tr>
        <?php foreach ($buscar_resultado as $b): ?>
        <tr>
            <td><?= $b['id'] ?></td>
            <td><?= $b['titulo'] ?></td>
            <td><?= $b['autor'] ?></td>
            <td><?= $b['categoria'] ?></td>
            <td><?= $b['disponible'] ? 'Sí' : 'No' ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<h2>Prestar libro</h2>
<form method="POST">
    ID del libro: <input type="number" name="libro_id" required>
    ID del usuario: <input type="number" name="usuario_id" required>
    <button type="submit" name="prestar">Prestar</button>
</form>