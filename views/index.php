<?php // views/index.php ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Inicio - Sistema de Calificaciones</title>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
</head>
<body>

    <nav>
        <a href="?action=index">Todos</a>
        <a href="?action=aprobados">Aprobados</a>
        <a href="?action=reprobados">Reprobados</a>
        <a href="?action=resumen">Resumen (Aprobó/Reprobó)</a>
    </nav>

    <h2>Lista de todos los alumnos</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th> 
            <th>Promedio Tareas</th>
            <th>Proyectos</th>
            <th>Final</th>
            <th>Estado</th>
        </tr>
        <?php foreach ($alumnos as $alumno): ?>
        <tr>
            <td><?= $alumno['ID_Alumno'] ?></td>
            <td><?= $alumno['nombre'] ?></td>
            <td><?= $alumno['apellido'] ?></td>
            <td><?= round($alumno['promTareas'], 2) ?></td>
            <td><?= $alumno['totalProy'] ?></td>
            <td><?= round($alumno['final'], 2) ?></td>
            <td class="<?= strtolower($alumno['estado']) ?>"><?= $alumno['estado'] ?></td> 
        </tr>
        <?php endforeach; ?>
    </table>

</body>

</html>
<?php // No hay sqlsrv_close($conn); aquí, lo maneja el punto de entrada. ?>