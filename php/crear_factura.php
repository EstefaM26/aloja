<?php
require_once 'db.php'; // Asegúrate de tener esta conexión a tu base de datos
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Factura</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 py-10">
    <div class="max-w-md mx-auto bg-white p-8 rounded shadow mb-10">
        <h2 class="text-2xl font-bold mb-6 text-center">Generar Factura</h2>
        <form action="generar_factura.php" method="POST" class="space-y-5">
            <div>
                <label for="idHUESPED" class="block text-sm font-medium text-gray-700">ID del Huésped</label>
                <input type="number" name="idHUESPED" id="idHUESPED" class="w-full mt-1 p-2 border rounded" required>
            </div>

            <div>
                <label for="idEMPLEADO" class="block text-sm font-medium text-gray-700">ID del Empleado</label>
                <input type="number" name="idEMPLEADO" id="idEMPLEADO" class="w-full mt-1 p-2 border rounded" required>
            </div>

            <div>
                <label for="estadia_id" class="block text-sm font-medium text-gray-700">ID de Estadía</label>
                <input type="number" name="estadia_id" id="estadia_id" class="w-full mt-1 p-2 border rounded" required>
            </div>

            <div>
                <label for="monto" class="block text-sm font-medium text-gray-700">Monto</label>
                <input type="number" name="monto" id="monto" step="0.01" class="w-full mt-1 p-2 border rounded" required>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Generar Factura</button>
        </form>
    </div>

    <!-- Tabla de historial de pagos -->
    <div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Historial de Pagos</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto border border-gray-300">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border">ID</th>
                        <th class="px-4 py-2 border">Huésped</th>
                        <th class="px-4 py-2 border">Empleado</th>
                        <th class="px-4 py-2 border">Estadía</th>
                        <th class="px-4 py-2 border">Monto</th>
                        <th class="px-4 py-2 border">Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("
                        SELECT p.id, h.NOMBRECOMPLETO AS huesped, e.NOMBRE_COMPLETO AS empleado, 
                               p.estadia_id, p.monto, p.fecha_pago
                        FROM pagosl p
                        INNER JOIN huesped h ON p.idHUESPED = h.idHUESPED
                        INNER JOIN empleado e ON p.idEMPLEADO = e.idEMPLEADO
                        ORDER BY p.fecha_pago DESC
                    ");

                    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $pago) {
                        echo "<tr>
                            <td class='border px-4 py-2'>{$pago['id']}</td>
                            <td class='border px-4 py-2'>{$pago['huesped']}</td>
                            <td class='border px-4 py-2'>{$pago['empleado']}</td>
                            <td class='border px-4 py-2'>{$pago['estadia_id']}</td>
                            <td class='border px-4 py-2'>$ {$pago['monto']}</td>
                            <td class='border px-4 py-2'>{$pago['fecha_pago']}</td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
