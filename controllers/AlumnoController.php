<?php
// controllers/AlumnoController.php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Alumno.php';

class AlumnoController {
    private $alumnoModel;

    public function __construct($conn) {
        $this->alumnoModel = new Alumno($conn);
    }

    // Muestra la lista completa de alumnos con todos los detalles
    public function index() {
        $alumnos = $this->alumnoModel->obtenerTodosLosAlumnos();
        // Carga la Vista
        require __DIR__ . '/../views/index.php';
    }

    // Muestra solo los alumnos aprobados
    public function aprobados() {
        $alumnos = $this->alumnoModel->obtenerTodosLosAlumnos();
        $alumnosFiltrados = array_filter($alumnos, fn($a) => $a['final'] >= 70);
        // Carga la Vista
        require __DIR__ . '/../views/aprobados.php';
    }

    // Muestra solo los alumnos reprobados
    public function reprobados() {
        $alumnos = $this->alumnoModel->obtenerTodosLosAlumnos();
        $alumnosFiltrados = array_filter($alumnos, fn($a) => $a['final'] < 70);
        // Carga la Vista
        require __DIR__ . '/../views/reprobados.php';
    }

    // Muestra el resumen de estado (Aprobó/Reprobó)
    public function resumen() {
        $alumnos = $this->alumnoModel->obtenerTodosLosAlumnos();
        // Carga la Vista
        require __DIR__ . '/../views/todos.php';
    }
}
?>