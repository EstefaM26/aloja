<?php
require_once("../config/conexion.php");
$conn = conectarDB();

// Registrar novedad
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar_novedad'])) {
    $stmt = $conn->prepare("INSERT INTO novedades (id_empleado, tipo, descripcion, fecha) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $_POST['id_empleado'], $_POST['tipo'], $_POST['descripcion'], $_POST['fecha']);
    $stmt->execute();
    $stmt->close();
}

// Registrar nómina
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar_nomina'])) {
    $stmt = $conn->prepare("INSERT INTO nomina (id_empleado, dias_trabajados, sueldo_base, deducciones, fecha_pago) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iidds", $_POST['id_empleado'], $_POST['dias_trabajados'], $_POST['sueldo_base'], $_POST['deducciones'], $_POST['fecha_pago']);
    $stmt->execute();
    $stmt->close();
}

// Obtener empleados
$empleados = $conn->query("SELECT idEMPLEADO, NOMBRE_COMPLETO FROM empleado");

// Obtener novedades
$novedades = $conn->query("
    SELECT n.id, e.NOMBRE_COMPLETO, n.tipo, n.descripcion, n.fecha
    FROM novedades n
    JOIN empleado e ON n.id_empleado = e.idEMPLEADO
    ORDER BY n.fecha DESC
");

// Obtener nómina
$nominas = $conn->query("
    SELECT nom.id, e.NOMBRE_COMPLETO, nom.dias_trabajados, nom.sueldo_base, nom.deducciones, nom.fecha_pago
    FROM nomina nom
    JOIN empleado e ON nom.id_empleado = e.idEMPLEADO
    ORDER BY nom.fecha_pago DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes de Nómina y Novedades</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">

    <h2>📋 Novedades</h2>
    <form method="POST" class="row g-3 mb-5">
        <input type="hidden" name="registrar_novedad" value="1">
        <div class="col-md-4">
            <label>Empleado</label>
            <select name="id_empleado" class="form-select" required>
                <?php $empleados->data_seek(0); while($e = $empleados->fetch_assoc()): ?>
                    <option value="<?= $e['idEMPLEADO'] ?>"><?= $e['NOMBRE_COMPLETO'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label>Tipo</label>
            <select name="tipo" class="form-select">
                <option value="Falta">Falta</option>
                <option value="Vacaciones">Vacaciones</option>
                <option value="Incapacidad">Incapacidad</option>
            </select>
        </div>
        <div class="col-md-4">
            <label>Fecha</label>
            <input type="date" name="fecha" class="form-control" required>
        </div>
        <div class="col-12">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control" required></textarea>
        </div>
        <div class="col-12">
            <button class="btn btn-success">Registrar Novedad</button>
        </div>
    </form>

    <h3>📑 Reporte de Novedades</h3>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Empleado</th>
                <th>Tipo</th>
                <th>Descripción</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php while($n = $novedades->fetch_assoc()): ?>
            <tr>
                <td><?= $n['id'] ?></td>
                <td><?= $n['NOMBRE_COMPLETO'] ?></td>
                <td><?= $n['tipo'] ?></td>
                <td><?= $n['descripcion'] ?></td>
                <td><?= $n['fecha'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <h2 class="mt-5">💵 Nómina</h2>
    <form method="POST" class="row g-3 mb-5">
        <input type="hidden" name="registrar_nomina" value="1">
        <div class="col-md-4">
            <label>Empleado</label>
            <select name="id_empleado" class="form-select" required>
                <?php $empleados->data_seek(0); while($e = $empleados->fetch_assoc()): ?>
                    <option value="<?= $e['idEMPLEADO'] ?>"><?= $e['NOMBRE_COMPLETO'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label>Días Trabajados</label>
            <input type="number" name="dias_trabajados" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label>Sueldo Base</label>
            <input type="number" name="sueldo_base" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label>Deducciones</label>
            <input type="number" name="deducciones" class="form-control">
        </div>
        <div class="col-md-3">
            <label>Fecha de Pago</label>
            <input type="date" name="fecha_pago" class="form-control" required>
        </div>
        <div class="col-12">
            <button class="btn btn-primary">Registrar Nómina</button>
        </div>
    </form>

    <h3>📊 Reporte de Nómina</h3>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Empleado</th>
                <th>Días</th>
                <th>Sueldo</th>
                <th>Deducciones</th>
                <th>Fecha de Pago</th>
            </tr>
        </thead>
        <tbody>
            <?php while($nom = $nominas->fetch_assoc()): ?>
            <tr>
                <td><?= $nom['id'] ?></td>
                <td><?= $nom['NOMBRE_COMPLETO'] ?></td>
                <td><?= $nom['dias_trabajados'] ?></td>
                <td>$<?= number_format($nom['sueldo_base'], 2) ?></td>
                <td>$<?= number_format($nom['deducciones'], 2) ?></td>
                <td><?= $nom['fecha_pago'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>
