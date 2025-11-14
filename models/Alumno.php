<?php
// models/Alumno.php
class Alumno {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lógica de negocio para calcular el promedio de tareas
    private function calcularPromedioTareas($row) {
        $a = $row['tarea_a'];
        $b = $row['tarea_b'];
        $c = $row['tarea_c'];
        // Fórmula: ((T1*.17) + (T2*.18) + (T3*.25)) * 10
        return ((($a * .17) + ($b * .18) + ($c * .25)) * 10);
    }

    // Lógica de negocio para calcular el total de proyectos
    private function calcularTotalProyectos($row) {
        $proy1 = $row['proyecto1'] ? 10 : 0; 
        $proy2 = $row['proyecto2'] ? 18 : 0; 
        $proy3 = $row['proyecto3'] ? 12 : 0; 
        return $proy1 + $proy2 + $proy3;
    }

    // Lógica de negocio para calcular la nota final y estado
    public function calcularDatosFinales($row) {
        $promTareas = $this->calcularPromedioTareas($row);
        $totalProy = $this->calcularTotalProyectos($row);
        // Final: (Promedio Tareas * 0.6) + (Total Proyectos * 0.4) [cite: 5]
        $final = ($promTareas) + ($totalProy); 
        $estado = ($final >= 70) ? 'Aprobado' : 'Reprobado'; 
        return ['promTareas' => $promTareas, 'totalProy' => $totalProy, 'final' => $final, 'estado' => $estado]; 
    }

    // Obtiene todos los alumnos con sus calificaciones
    public function obtenerTodosLosAlumnos() {
        $sql = "
        SELECT 
            a.id AS ID_Alumno, a.nombre, a.apellido,
            c.tarea_a, c.tarea_b, c.tarea_c,
            c.proyecto1, c.proyecto2, c.proyecto3,
            c.fecha_creacion AS fecha_calificacion
        FROM alumnos.dbo.alumnos AS a
        INNER JOIN alumnos.dbo.calificaciones AS c ON a.id = c.idAlum
        ORDER BY a.id;
        ";

        $stmt = sqlsrv_query($this->conn, $sql); 
        if ($stmt === false) die(print_r(sqlsrv_errors(), true));
        
        $alumnos = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) { 
            $datosFinales = $this->calcularDatosFinales($row);
            $alumnos[] = array_merge($row, $datosFinales);
        }
        sqlsrv_free_stmt($stmt);
        return $alumnos;
    }
}
?>