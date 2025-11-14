<?php
// config/conexion.php

$serverName = "DANILO\\SQLEXPRESS";
$connectionOptions = [
    "Database" => "alumnos",
    "TrustServerCertificate" => true,
    "Encrypt" => false
];
$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>