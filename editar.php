<?php
include 'conexion.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM bodegas WHERE id = :id");
$stmt->execute([':id' => $id]);
$bodega = $stmt->fetch(PDO::FETCH_ASSOC);

$encargados = $conn->query("SELECT id, CONCAT(nombre, ' ', primer_apellido) as nombre_completo FROM encargados")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $dotacion = $_POST['dotacion'];
    $encargado_id = $_POST['encargado_id'];
    $estado = $_POST['estado'];

    $sql = "UPDATE bodegas SET nombre = :nombre, direccion = :direccion, dotacion = :dotacion, encargado_id = :encargado_id, estado = :estado WHERE id = :id";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nombre' => $nombre,
        ':direccion' => $direccion,
        ':dotacion' => $dotacion,
        ':encargado_id' => $encargado_id,
        ':estado' => $estado,
        ':id' => $id
    ]);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Bodega</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Editar Bodega</h1>
        
        <form method="POST" class="form">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?php echo htmlspecialchars($bodega['nombre']); ?>" required>
            </div>

            <div class="form-group">
                <label>Dirección:</label>
                <input type="text" name="direccion" value="<?php echo htmlspecialchars($bodega['direccion']); ?>" required>
            </div>

            <div class="form-group">
                <label>Dotación:</label>
                <input type="number" name="dotacion" value="<?php echo $bodega['dotacion']; ?>" required>
            </div>

            <div class="form-group">
                <label>Encargado:</label>
                <select name="encargado_id" required>
                    <?php foreach ($encargados as $enc): ?>
                    <option value="<?php echo $enc['id']; ?>" <?php echo ($bodega['encargado_id'] == $enc['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($enc['nombre_completo']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Estado:</label>
                <select name="estado" required>
                    <option value="Activada" <?php echo ($bodega['estado'] == 'Activada') ? 'selected' : ''; ?>>Activada</option>
                    <option value="Desactivada" <?php echo ($bodega['estado'] == 'Desactivada') ? 'selected' : ''; ?>>Desactivada</option>
                </select>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-create">Guardar Cambios</button>
                <a href="index.php" class="btn btn-cancel">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>