<?php
include 'conexion.php';

$encargados = $conn->query("SELECT id, CONCAT(nombre, ' ', primer_apellido) as nombre_completo FROM encargados")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $dotacion = $_POST['dotacion'];
    $encargado_id = $_POST['encargado_id'];
    $estado = 'Activada';

    $sql = "INSERT INTO bodegas (codigo, nombre, direccion, dotacion, encargado_id, estado) 
            VALUES (:codigo, :nombre, :direccion, :dotacion, :encargado_id, :estado)";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':codigo' => $codigo,
        ':nombre' => $nombre,
        ':direccion' => $direccion,
        ':dotacion' => $dotacion,
        ':encargado_id' => $encargado_id,
        ':estado' => $estado
    ]);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Bodega</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Crear Nueva Bodega</h1>
        
        <form method="POST" class="form">
            <div class="form-group">
                <label>Código (máx 5 caracteres):</label>
                <input type="text" name="codigo" maxlength="5" required>
            </div>

            <div class="form-group">
                <label>Nombre (máx 100 caracteres):</label>
                <input type="text" name="nombre" maxlength="100" required>
            </div>

            <div class="form-group">
                <label>Dirección:</label>
                <input type="text" name="direccion" required>
            </div>

            <div class="form-group">
                <label>Dotación (cantidad de personas):</label>
                <input type="number" name="dotacion" required>
            </div>

            <div class="form-group">
                <label>Encargado:</label>
                <select name="encargado_id" required>
                    <option value="">-- Selecciona un encargado --</option>
                    <?php foreach ($encargados as $enc): ?>
                    <option value="<?php echo $enc['id']; ?>"><?php echo htmlspecialchars($enc['nombre_completo']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-create">Crear Bodega</button>
                <a href="index.php" class="btn btn-cancel">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>