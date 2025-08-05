<?php
include '../config/conexion.php';
$conn = conectarDB();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nombre = $_POST['nombre_habitacion'];
    $capacidad = $_POST['capacidad'];

    $rutaImagen = null;

    if (!empty($_FILES['imagen']['name'])) {
        $imagenNombre = $_FILES['imagen']['name'];
        $imagenTmp = $_FILES['imagen']['tmp_name'];
        $imagenTipo = $_FILES['imagen']['type'];

        $permitidas = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($imagenTipo, $permitidas)) {
            echo "<script>alert('Formato de imagen no permitido'); history.back();</script>";
            exit();
        }
        $carpeta = "imagenes_habitaciones/";
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $nombreImagenFinal = time() . "_" . basename($imagenNombre);
        $rutaImagen = $carpeta . $nombreImagenFinal;
        move_uploaded_file($imagenTmp, $rutaImagen);
    }

    if ($rutaImagen) {
        $sql = "UPDATE HABITACION SET NOMBRE = ?, CAPACIDAD = ?, IMAGEN = ? WHERE idHABITACIONES= ? ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sisi", $nombre, $capacidad, $rutaImagen, $id);
    } else {
        $sql = "UPDATE HABITACION SET NOMBRE = ?, CAPACIDAD = ? WHERE idHABITACIONES= ? ";
        $stmt =  $conn->prepare($sql);
        $stmt->bind_param("sii", $nombre, $capacidad, $id);
    }

    if ($stmt->execute()) {
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Actualizado',
                    text: 'La habitacion fue actualizada correctamente',
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    window.location.href = 'panelAdmin.php?seccion=habitaciones';
                });
            </script>
        </body>
        </html>";
    } else {
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error con la imagen',
                    text: 'Error al registrar la habitación.',
                    confirmButtonText: 'Volver'
                }).then(() => {
                    window.history.back();
                });
            </script>
        </body>
        </html>";
        exit();
    }
    $stmt->close();
    $conn->close();
}
