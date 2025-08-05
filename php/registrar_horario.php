<?php
include '../config/conexion.php';
$conn = conectarDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $empleado = $_POST['empleado'];
    $dias = isset($_POST['dias']) ? implode(',', $_POST['dias']) : '';
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fin = $_POST['hora_fin'];
    $observaciones = $_POST['observaciones'];

    $sql = "INSERT INTO horarios (empleado, dias, hora_inicio, hora_fin, observaciones)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $empleado, $dias, $hora_inicio, $hora_fin, $observaciones);

    if ($stmt->execute()) {
        echo "Horario registrado correctamente.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Método no permitido.";
}
?>
