<?php
require_once("../config/conexion.php");
$conn = conectarDB();
$estadias = $conn->query("SELECT * FROM ESTADIAS");
?>

<div class="container mt-4">
    <h2 class="text-md-start text-center">Gestión de Estadías</h2>

    <form action="registrar_estadia.php" id="formEstadia" method="POST" class="needs-validation" novalidate>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="fecha_inicio" class="form-label">Fecha de inicio</label>
                <input type="datetime-local" name="fecha_inicio" id="fecha_inicio"  class="form-control" required>
            </div>

            <div class="col-md-6">
                <label for="fecha_fin" class="form-label">Fecha de finalización</label>
                <input type="datetime-local" class="form-control" name="fecha_fin"  id="fecha_fin">
                <div class="invalid-feedback">La fecha fin debe ser mayor que la fecha de inicio</div>
            </div>

            <div class="col-md-6">
                <label for="documento" class="form-label">Documento del huesped</label>
                <input class="form-control" type="text" name="documento" id="documento" required pattern="[0-9]{5,15}">
                <div class="invalid-feedback">Ingresa un número de documento válido (solo números, entre 5 y 15 dígitos).</div>
            </div>

            <div class="col-md-6">
                <label for="idhabitacion" class="form-label">ID de la habitación</label>
                <input class="form-control" type="number" name="idhabitacion" required pattern="[0-9]+" min="1">
                <div class="invalid-feedback">Ingrese un número válido</div>
            </div>

            <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary mb-2" id="btnGuardar">Guardar estadía</button>
            </div>

        </div>
    </form>

    <h3 class="mt-5 mb-3 text-md-start text-center">Listado de Estadías</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center table-sm">
            <thead class="table-light">
                <tr>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Fecha Registro</th>
                    <th>Doc. Huesped</th>
                    <th>ID Habitacion</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php while($row = $estadias->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['FECHA_INICIO']) ?></td>
                        <td><?= htmlspecialchars($row['FECHA_FIN']) ?></td>
                        <td><?= htmlspecialchars($row['FECHA_REGISTRO']) ?></td>
                        <?php $huespedes = $conn->query("SELECT DOCUMENTO FROM HUESPED WHERE idHUESPED = " . $row['idHUESPED']);
                        $huesped = $huespedes->fetch_assoc(); ?>
                        <td><?= htmlspecialchars($huesped['DOCUMENTO']) ?></td>
                        <td><?= htmlspecialchars($row['idHABITACIONES']) ?></td>
                        <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($row['OBSERVACIONES']) ?>"><?= htmlspecialchars($row['OBSERVACIONES']) ?></td>
                        <td>
                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                <a href="editar_huesped.php?id=<?= $row['idESTADIA'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="eliminar_huesped.php?id=<?= $row['idESTADIA'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Desea inhabilitar este huésped?')">Inhabilitar</a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="../js/validaciones.js"></script>
<script>

</script>

<script>
    // Call the specific validation function for this form
    inicializarValidacionEstadias(); 
</script>