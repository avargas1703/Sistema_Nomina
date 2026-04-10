<?php
include("Database/connection.php");

$sql = "SELECT id, nombre, apellido, fecha_ingreso FROM empleados";
$stmt = $conexion->prepare($sql);
$stmt->execute();
$empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idEmpleado = $_POST["empleado"];

    $sqlEmpleado = "SELECT nombre, apellido, fecha_ingreso FROM empleados WHERE id = ?";
    $stmtEmpleado = $conexion->prepare($sqlEmpleado);
    $stmtEmpleado->execute([$idEmpleado]);
    $empleado = $stmtEmpleado->fetch(PDO::FETCH_ASSOC);

    if ($empleado) {
        $fechaIngreso = new DateTime($empleado["fecha_ingreso"]);
        $fechaActual = new DateTime();

        $diferencia = $fechaIngreso->diff($fechaActual);

        $mesesTrabajados = ($diferencia->y * 12) + $diferencia->m;
        $diasVacaciones = $mesesTrabajados;

        $mensaje = "El empleado " . $empleado["nombre"] . " " . $empleado["apellido"] . 
                   " tiene aprobados " . $diasVacaciones . " días de vacaciones.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Vacaciones</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Solicitud de Vacaciones</h1>

    <form method="POST" action="">
        <label for="empleado">Seleccione un empleado:</label>
        <select name="empleado" id="empleado" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($empleados as $emp): ?>
                <option value="<?php echo $emp['id']; ?>">
                    <?php echo $emp['nombre'] . " " . $emp['apellido']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>
        <button type="submit">Solicitar Vacaciones</button>
    </form>

    <br>

    <?php if (!empty($mensaje)): ?>
        <p><strong><?php echo $mensaje; ?></strong></p>
    <?php endif; ?>

    <br>
    <a href="index.php">Volver</a>

</body>
</html>