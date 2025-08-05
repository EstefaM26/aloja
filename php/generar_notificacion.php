<?php
// generar_notificacion.php
include 'conexion.php';

$usuario = $_POST['usuario'];
$mensaje = $_POST['mensaje'];

$query = "INSERT INTO notificaciones (usuario, mensaje) VALUES ('$usuario', '$mensaje')";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", '$usuario', '$mensaje');

if ($stmt->execute()) {
    echo "Notificación generada exitosamente.";
} else {
    echo "Error al generar la notificación.";
}
?>
