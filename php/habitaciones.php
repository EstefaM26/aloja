<?php
include '../config/conexion.php';
$conn = conectarDB();
$sql = "SELECT * FROM habitacion";
$resultado = $conn->query($sql);
?>



<div class="container mt-4">
    <h2>Registrar Habitación</h2>
    <br>
    <form action="guardar_habitacion.php" method="POST" enctype="multipart/form-data">
        <!-- Selección de Nombre de la Habitación -->
        <div class="mb-3">
            <label for="nombre_habitacion" class="form-label">Nombre de la Habitación</label>
            <select class="form-select" id="nombre_habitacion" name="nombre_habitacion" required>
                <option value="Estándar Individual">Estándar Individual</option>
                <option value="Estándar Doble">Estándar Doble</option>
                <option value="Habitación Deluxe">Habitación Compartida</option>
                <option value="Suite Junior">Suite Familiar</option>
            </select>
        </div>

        <!-- Capacidad de la Habitación -->
        <div class="mb-3">
            <label for="capacidad" class="form-label">Capacidad</label>
            <input type="number" class="form-control" id="capacidad" name="capacidad" min="1" max="10" required>
        </div>

        <!-- Subir Imagen de la Habitación -->
        <div class="mb-3">
            <label for="imagen" class="form-label">Imagen de la Habitación</label>
            <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*" required>
            <br>
            <img id="vista-previa" src="#" alt="Vista previa de la imagen" class="img-fluid mt-2 d-none" width="200">
        </div>

        <!-- Botón de Envío -->
        <button type="submit" class="btn btn-info mb-2">Guardar</button>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped ">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Capacidad</th>
                    <th>Imagen</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $resultado->fetch_assoc()): ?>
                    <tr data-id="<?= $row['idHABITACIONES'] ?>">
                        <td><?= $row['NOMBRE'] ?></td>
                        <td><?= $row['CAPACIDAD'] ?></td>
                        <td><img src="<?= $row['IMAGEN'] ?>" alt="Habitacion" width="100"></td>
                        <div class="d-flex justify-content-center gap-1">
                            <td class="text-center ">
                                <a href="#" class="btn btn-success" onclick="cargarContenido('editar_habitacion.php?id=<?= $row['idHABITACIONES'] ?>')">Editar</a>
                                <button class="btn btn-danger" onclick="eliminarHabitacion('<?= $row['idHABITACIONES'] ?>')">Eliminar</button>
                            </td>
                        </div>
                    </tr>


                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Script para mostrar vista previa de la imagen -->
<script>
    document.getElementById('imagen').addEventListener('change', function(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const preview = document.getElementById('vista-previa');
            preview.src = reader.result;
            preview.classList.remove('d-none'); // Muestra la imagen
        }
        reader.readAsDataURL(event.target.files[0]);
    });
</script>
<script>
function eliminarHabitacion(id) {
    if (confirm('¿Estás seguro de que deseas eliminar esta habitación?')) {
        fetch('eliminar_habitacion.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const fila = document.querySelector(`tr[data-id="${id}"]`);
                    if (fila) fila.remove();
                    alert('✅ Habitación eliminada exitosamente.');
                } else {
                    alert('❌ Error al eliminar habitación: ' + (data.error || ''));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Error al conectar con el servidor.');
            });
    }
}

</script>

<script src="js/validaciones.js"></script>
<script>
    inicializarValidacionHabitaciones();
</script>