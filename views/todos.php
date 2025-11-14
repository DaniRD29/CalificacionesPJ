<?php // views/todos.php ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Todos los Alumnos - Sistema de Calificaciones</title>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
</head>

<body>
    <nav>
        <a href="?action=index">Volver al inicio</a>
    </nav>
    <h2>Todos los alumnos con su estado</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Estado</th>
        </tr>
        <?php foreach ($alumnos as $alumno):
        // $alumno['estado'] ya viene precalculado como 'Aprobado' o 'Reprobado'
        $estado = $alumno['estado'];
        ?>
        <tr>
            <td><?= $alumno['ID_Alumno'] ?></td>
            <td><?= $alumno['nombre'] ?></td>
            <td><?= $alumno['apellido'] ?></td>
            <td class="<?= strtolower($estado) ?>"><?= $estado ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>