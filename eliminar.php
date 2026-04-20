<?php
include 'conexion.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("DELETE FROM bodegas WHERE id = :id");
    $stmt->execute([':id' => $id]);

    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM bodegas WHERE id = :id");
$stmt->execute([':id' => $id]);
$bodega = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Bodega</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Eliminar Bodega</h1>
        
        <div class="alert alert-danger">
            <p>¿Estás seguro de que deseas eliminar la bodega <strong><?php echo htmlspecialchars($bodega['nombre']); ?></strong>?</p>
            <p style="color: red;">⚠️ Esta acción NO se puede deshacer.</p>
        </div>

        <form method="POST" style="margin-top: 20px;">
            <button type="submit" class="btn btn-delete">Sí, Eliminar</button>
            <a href="index.php" class="btn btn-cancel">Cancelar</a>
        </form>
    </div>
</body>
</html>