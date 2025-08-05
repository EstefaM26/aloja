<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION['datos_factura'] = [
        'idHUESPED'   => $_POST['idHUESPED'],
        'idEMPLEADO'  => $_POST['idEMPLEADO'],
        'estadia_id'  => $_POST['estadia_id'],
        'fecha'       => date('Y-m-d'),
        'monto'       => $_POST['monto']
    ];

    header("Location: factura.php");
    exit;
} else {
    echo "Acceso no permitido.";
}
