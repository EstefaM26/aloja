<?php
header('Content-Type: application/json');
include '../config/conexion.php';
$conn = conectarDB();

// Obtener datos de la solicitud AJAX
$data = json_decode(file_get_contents('php://input'), true);
if (isset($data['numero']) && isset($data['estado'])) {
    $numero = intval($data['numero']);
    $estado = $data['estado'];

    // Actualizar el estado en la base de datos
    $sql = "UPDATE habitacion SET estado = ? WHERE numero = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $estado, $numero);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar el estado.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos.']);
}

$conn->close();
?>
