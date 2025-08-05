<?php
include '../config/conexion.php'; // Conexión a la BD

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Datos enviados desde el formulario
    $nombre_completo = $_POST['empleado_nombre'];
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    $rol = $_POST['rol'];

    // Conexión a la base de datos
    $conn = conectarDB();
    $sql = "INSERT INTO EMPLEADO (NOMBRE_COMPLETO, USUARIO, PASSWORD, ROL) VALUES (?, ?, ?, ?)";

    // Preparar la consulta
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssss", $nombre_completo, $usuario, $password, $rol);

        // Ejecutar la consulta y manejar el resultado
        if ($stmt->execute()) {
            mostrarMensaje(
                "success",
                "Empleado registrado",
                "El empleado ha sido registrado exitosamente.",
                "panelAdmin.php"
            );
        } else {
            mostrarMensaje(
                "error",
                "Error",
                "No se pudo registrar el empleado.",
                "panelAdmin.php"
            );
        }

        // Cerrar el statement
        $stmt->close();
    } else {
        mostrarMensaje(
            "error",
            "Error",
            "No se pudo preparar la consulta.",
            "panelAdmin.php"
        );
    }

    // Cerrar la conexión
    $conn->close();
}

/**
 * Función para mostrar mensajes con SweetAlert
 * @param string $icon Icono del mensaje (success, error, warning)
 * @param string $title Título del mensaje
 * @param string $text Texto del mensaje
 * @param string $redirect URL a redirigir
 */
function mostrarMensaje($icon, $title, $text, $redirect)
{
    echo "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: '{$icon}',
                title: '{$title}',
                text: '{$text}',
                confirmButtonText: 'Aceptar'
            }).then(() => {
                window.location.href = '{$redirect}';
            });
        </script>
    </body>
    </html>";
    exit(); // Detener el script después de mostrar el mensaje
}
?>
