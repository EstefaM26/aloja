<?php
include '../config/conexion.php';
$conn = conectarDB();

$id = $_GET['id'];
$sql = "SELECT * FROM HABITACION WHERE idHABITACIONES = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$habitacion = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>

<body>
    <div class="container mt-4">
        <h2>Editar habitacion</h2>
        <form action="actualizar_habitacion.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $habitacion['idHABITACIONES'] ?>">

            <div class="mb-3">
                <label for="nombre_habitacion" class="form-label">Nombre de habitacion</label>
                <select class="form-select" name="nombre_habitacion" id="nombre_habitacion" required>
                    <?php
                    $nombres = ["Habitación individual", "Habitación Doble", "Habitacion Compartida", "Suite Familiar"];
                    foreach ($nombres as $nombre) {
                        $selected = $habitacion["NOMBRE"] == $nombre ? 'selected' : '';
                        echo "<option value='$nombre' $selected>$nombre</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="capacidad" class="form-label">Capacidad</label>
                <input class="form-control" type="text" name="capacidad" id="capacidad" value="<?= $habitacion['CAPACIDAD'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen Actual:</label><br>
                <img src="<?= $habitacion['IMAGEN'] ?>" width="200" alt="habitacion"><br><br>
                <label for="imagen" class="form-label">Cambiar imagen(opcional)</label><br>
                <input type="file" class="form-control" name="imagen" id="imagen" accept="image/*">
            </div>

            <button class="btn btn-primary">Actualizar</button>
        </form>
    </div>
</body>

</html>