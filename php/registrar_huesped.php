<?php
include '../config/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
     $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
    $tipodocumento = isset($_POST['tipodocumento']) ? $_POST['tipodocumento'] : '';
    $documento = isset($_POST['documento']) ? $_POST['documento'] : '';
    $telefono = isset($_POST['telefono']) ? $_POST['telefono'] : '';
    $nombre_contacto = isset($_POST['nombre_contacto']) ? $_POST['nombre_contacto'] : '';
    $telefono_contacto = isset($_POST['telefono_contacto']) ? $_POST['telefono_contacto'] : '';
    $observaciones = isset($_POST['observaciones']) ? $_POST['observaciones'] : '';



    // Basic server-side validation for required fields
    if (empty($nombre) || empty($tipodocumento) || empty($documento) || empty($telefono) || empty($nombre_contacto) || empty($telefono_contacto)) {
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
                    title: 'Error de validación',
                    text: 'Todos los campos obligatorios deben ser llenados.',
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    window.history.back(); // Go back to the form
                });
            </script>
        </body>
        </html>";
        exit();
    }

    $conn = conectarDB();

    // --- Start of new code for duplicate check ---
    $checkSql = "SELECT COUNT(*) FROM HUESPED WHERE DOCUMENTO = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("s", $documento);
    $checkStmt->execute();
    $checkStmt->bind_result($count);
    $checkStmt->fetch();
    $checkStmt->close();

    if ($count > 0) {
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
                    title: 'Error al registrar',
                    text: 'El documento de identidad ya existe.',
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    window.location.href = 'panelAdmin.php?seccion=huespedes'; // Redirect to the guests list
                });
            </script>
        </body>
        </html>";
        exit();
    }


    $sql = "INSERT INTO huesped(nombrecompleto, tipodocumento, documento, telefonohuesped, nombrecontacto, telefonodecontacto, observaciones)
             VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $nombre, $tipodocumento, $documento, $telefono, $nombre_contacto, $telefono_contacto, $observaciones);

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
                    title: 'Huésped registrado',
                    text: 'El huésped se ha guardado correctamente.',
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    window.location.href = 'panelAdmin.php?seccion=huespedes'; // Redirect to the guests list
                });
            </script>
        </body>
        </html>";
        exit();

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
                    title: 'Error al registrar',
                    text: 'Hubo un problema al guardar el huésped en la base de datos.',
                    confirmButtonText: 'Volver'
                }).then(() => {
                    window.history.back(); // Go back to the form
                });
            </script>
        </body>
        </html>";
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    // If someone tries to access this page directly without POST
    header("Location: panelAdmin.php?seccion=huespedes");
    exit();
}
?>