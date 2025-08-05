<?php
include '../config/conexion.php';
$conn = conectarDB();

$sql = "SELECT * FROM horarios";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table class='table'>";
    echo "<thead><tr><th>Empleado</th><th>Días</th><th>Inicio</th><th>Fin</th><th>Observaciones</th></tr></thead>";
    echo "<tbody>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['empleado']}</td>
                <td>{$row['dias']}</td>
                <td>{$row['hora_inicio']}</td>
                <td>{$row['hora_fin']}</td>
                <td>{$row['observaciones']}</td>
              </tr>";
    }
    echo "</tbody></table>";
} else {
    echo "<p>No hay horarios registrados.</p>";
}

$conn->close();
?>
