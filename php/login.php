<?php
session_start();
include '../config/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $conn = conectarDB();

    $query = "SELECT * FROM EMPLEADO WHERE USUARIO = ? AND PASSWORD = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $usuario, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $_SESSION['usuario'] = $row['USUARIO'];
        $_SESSION['rol'] = $row['ROL'];
        $_SESSION['nombre_completo'] = $row['NOMBRE_COMPLETO'];
        if ($row['ROL'] == 'ADMIN') {
            header("Location: panelAdmin.php");
            exit();
        } elseif ($row['ROL'] == 'EMPLEADO') {
            header("Location: panelEmpleado.php");
            exit();
        }
    } else {
        echo "<script>alert('Acceso denegado. Usuario o contraseña incorrectos'); 
        window.location.href='../index.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>


