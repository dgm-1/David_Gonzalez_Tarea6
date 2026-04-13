<?php
require_once 'funciones.php';

$tareas = obtenerTareas();
$total = contarTareas($tareas);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de tareas</title>
</head>
<body>
    <h1>Mi lista de tareas</h1>
    <ul>
        <?php foreach ($tareas as $tarea): ?>
            <li><?php echo $tarea; ?></li>
        <?php endforeach; ?>
    </ul>
    <p>Total de tareas: <?php echo $total; ?></p>
</body>
</html>