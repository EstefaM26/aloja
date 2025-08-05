<?php
include '../config/conexion.php';
$conn = conectarDB();

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['id'])) {
    $id = intval($data['id']);

    // Verificar si la habitación existe
    $sql_select = "SELECT * FROM habitacion WHERE idHABITACIONES = ?";
    $stmt_select = $conn->prepare($sql_select);
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();

    if ($result->num_rows > 0) {
        // Eliminar la habitación
        $sql_delete = "DELETE FROM habitacion WHERE idHABITACIONES = ?";
        $stmt_delete = $conn->prepare($sql_delete);
        $stmt_delete->bind_param("i", $id);

        if ($stmt_delete->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar la habitación.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'La habitación no existe.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID no proporcionado.']);
}

$conn->close();
