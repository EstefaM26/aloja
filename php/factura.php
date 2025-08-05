<?php
session_start();
require_once __DIR__ . '/../vendor/autoload.php';  // ajusta si es necesario

require_once 'db.php';


use Dompdf\Dompdf;
use Dompdf\Options;

if (!isset($_SESSION['datos_factura'])) {
    die("No hay datos para generar la factura.");
}

$datos = $_SESSION['datos_factura'];

// Obtener datos de la base de datos
$stmt = $pdo->prepare("SELECT NOMBRECOMPLETO FROM huesped WHERE idHUESPED = ?");
$stmt->execute([$datos['idHUESPED']]);
$huesped = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT NOMBRE_COMPLETO FROM empleado WHERE idEMPLEADO = ?");
$stmt->execute([$datos['idEMPLEADO']]);
$empleado = $stmt->fetchColumn();

// Insertar el pago sin verificar si ya existe
$stmt = $pdo->prepare("INSERT INTO pagosl (idHUESPED, idEMPLEADO, estadia_id, monto, fecha_pago) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([
    $datos['idHUESPED'],
    $datos['idEMPLEADO'],
    $datos['estadia_id'],
    $datos['monto'],
    $datos['fecha']
]);


// HTML de la factura
$html = "
<h1 style='text-align: center;'>Factura de Pago</h1>
<hr>
<p><strong>Fecha de Pago:</strong> {$datos['fecha']}</p>
<p><strong>Huésped:</strong> {$huesped}</p>
<p><strong>Empleado:</strong> {$empleado}</p>
<p><strong>ID de Estadía:</strong> {$datos['estadia_id']}</p>
<p><strong>Monto:</strong> $ {$datos['monto']}</p>
";




// Generar PDF con Dompdf
$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("factura_pago.pdf", ["Attachment" => false]);
