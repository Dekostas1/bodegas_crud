<?php
include 'conexion.php';

$estado_filtro = isset($_GET['estado']) ? $_GET['estado'] : '';

$sql = "SELECT b.id, b.codigo, b.nombre, b.direccion, b.dotacion, 
               CONCAT(e.nombre, ' ', e.primer_apellido) as encargado,
               b.fecha_creacion, b.estado
        FROM bodegas b
        LEFT JOIN encargados e ON b.encargado_id = e.id";

if ($estado_filtro && $estado_filtro != 'Ambos') {
    $sql .= " WHERE b.estado = '$estado_filtro'";
}

$sql .= " ORDER BY b.id DESC";
$result = $conn->query($sql);
$bodegas = $result->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Bodegas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Gestión de Bodegas</h1>
        
        <div class="form-section">
            <a href="crear.php" class="btn btn-create">+ Nueva Bodega</a>
        </div>

        <div class="filter-section">
            <form method="GET">
                <label>Filtrar por estado:</label>
                <select name="estado">
                    <option value="">-- Todos --</option>
                    <option value="Activada" <?php echo ($estado_filtro == 'Activada') ? 'selected' : ''; ?>>Activada</option>
                    <option value="Desactivada" <?php echo ($estado_filtro == 'Desactivada') ? 'selected' : ''; ?>>Desactivada</option>
                </select>
                <button type="submit" class="btn">Filtrar</button>
            </form>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Dotación</th>
                    <th>Encargado</th>
                    <th>Fecha Creación</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bodegas as $bodega): ?>
                <tr>
                    <td><?php echo htmlspecialchars($bodega['codigo']); ?></td>
                    <td><?php echo htmlspecialchars($bodega['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($bodega['direccion']); ?></td>
                    <td><?php echo $bodega['dotacion']; ?></td>
                    <td><?php echo htmlspecialchars($bodega['encargado'] ?? 'N/A'); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($bodega['fecha_creacion'])); ?></td>
                    <td><span class="estado-<?php echo strtolower($bodega['estado']); ?>"><?php echo $bodega['estado']; ?></span></td>
                    <td>
                        <a href="editar.php?id=<?php echo $bodega['id']; ?>" class="btn btn-edit">Editar</a>
                        <a href="eliminar.php?id=<?php echo $bodega['id']; ?>" class="btn btn-delete" onclick="return confirm('¿Estás seguro?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="script.js"></script>
</body>
</html>