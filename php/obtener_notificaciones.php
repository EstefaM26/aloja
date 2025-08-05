<?php
include 'conexion.php'; // Conexión a la base de datos
include 'funciones.php'; // Función de notificación

// Variables de ejemplo
$usuario = 'empleado1';
$mensaje = 'Servicio de habitación en la 102';

// Llamar a la función
if ('ObtenerNotificacion'($conn, $usuario, $mensaje)) {
    echo "Notificación agregada.";
} else {
    echo "Error al agregar notificación.";
}
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Función para obtener notificaciones
        function obtenerNotificaciones() {
            $.ajax({
                url: 'obtener_notificaciones.php',
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.length > 0) {
                        $('#notificaciones').empty();
                        $.each(data, function(index, notificacion) {
                            $('#notificaciones').append('<li>' + notificacion.mensaje + '</li>');
                        });
                    } else {
                        $('#notificaciones').html('<li>No hay notificaciones nuevas.</li>');
                    }
                },
                error: function() {
                    console.error('Error al obtener las notificaciones.');
                }
            });
        }

        // Llamar a la función al cargar la página
        obtenerNotificaciones();
    });
</script>




