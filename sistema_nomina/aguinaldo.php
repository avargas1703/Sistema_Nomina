<?php
include("Database/connection.php");

if (!isset($_GET['id'])) {
    die("Empleado no seleccionado.");
}

$id = $_GET['id'];

$sqlEmpleado = "SELECT nombre, apellido FROM empleados WHERE id = ?";
$stmtEmpleado = $conexion->prepare($sqlEmpleado);
$stmtEmpleado->execute([$id]);
$empleado = $stmtEmpleado->fetch(PDO::FETCH_ASSOC);

if (!$empleado) {
    die("Empleado no encontrado.");
}

$sqlSalarios = "SELECT SUM(salario_reportado) AS total_salarios 
                FROM salarios 
                WHERE id_empleado = ?";
$stmtSalarios = $conexion->prepare($sqlSalarios);
$stmtSalarios->execute([$id]);
$resultado = $stmtSalarios->fetch(PDO::FETCH_ASSOC);

$totalSalarios = $resultado['total_salarios'];
$aguinaldo = $totalSalarios / 12;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cálculo de Aguinaldo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Cálculo de Aguinaldo</h1>

    <p><strong>Empleado:</strong> <?php echo $empleado['nombre'] . " " . $empleado['apellido']; ?></p>
    <p><strong>Total de salarios acumulados:</strong> ₡<?php echo number_format($totalSalarios, 2); ?></p>
    <p><strong>Aguinaldo calculado:</strong> ₡<?php echo number_format($aguinaldo, 2); ?></p>

    <br>
    <a href="index.php">Volver</a>

</body>
</html>