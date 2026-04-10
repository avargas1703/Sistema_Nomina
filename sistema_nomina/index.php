<?php
include("Database/connection.php");

$sql = "SELECT * FROM empleados";
$stmt = $conexion->prepare($sql);
$stmt->execute();
$empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Nómina</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Sistema de Gestión de Colaboradores</h1>

    <h2>Lista de Empleados</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Fecha de Ingreso</th>
                <th>Departamento</th>
                <th>Aguinaldo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($empleados as $empleado): ?>
                <tr>
                    <td><?php echo $empleado['id']; ?></td>
                    <td><?php echo $empleado['nombre']; ?></td>
                    <td><?php echo $empleado['apellido']; ?></td>
                    <td><?php echo $empleado['fecha_ingreso']; ?></td>
                    <td><?php echo $empleado['departamento']; ?></td>
                    <td>
                        <a href="aguinaldo.php?id=<?php echo $empleado['id']; ?>">Calcular</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <br><br>

    <a href="vacaciones.php">Solicitar Vacaciones</a>

</body>
</html>