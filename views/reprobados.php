<?php // views/reprobados.php ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reprobados</title>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
</head>

<body>
    <nav><a href="?action=index">Volver al inicio</a></nav>
    <h2>Lista de alumnos reprobados</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Final</th>
            <th>Estado</th>
        </tr>
  
        <?php foreach ($alumnosFiltrados as $alumno): ?>
        <tr>
            <td><?= $alumno['ID_Alumno'] ?></td>
            <td><?= $alumno['nombre'] ?></td>
            <td><?= $alumno['apellido'] ?></td>
            <td><?= round($alumno['final'], 2) ?></td>
            <td class="reprobado">Reprobado</td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>