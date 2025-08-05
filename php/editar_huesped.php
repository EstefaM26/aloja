<?php
include '../config/conexion.php';
$conn = conectarDB();

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = "SELECT * FROM huesped WHERE idHUESPED = $id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $huesped = $result->fetch_assoc();
    } else {
        die("Huésped no encontrado.");
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Editar Huésped</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
  <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">
    <h2 class="text-xl font-bold text-purple-700 mb-4">Editar Huésped</h2>

    <form method="POST" action="actualizar_huesped.php">
      <!-- Puedes usar action="" si se envía al mismo archivo -->
      <input type="hidden" name="idHUESPED" value="<?= $huesped['idHUESPED'] ?>">
      
      <div class="grid grid-cols-1 gap-4">
        <div>
          <label>Nombre completo</label>
          <input type="text" name="NOMBRECOMPLETO" value="<?= htmlspecialchars($huesped['NOMBRECOMPLETO']) ?>" class="w-full border px-3 py-2 rounded" required>
        </div>
        <div>
          <label>Tipo de documento</label>
          <input type="text" name="TIPODOCUMENTO" value="<?= htmlspecialchars($huesped['TIPODOCUMENTO']) ?>" class="w-full border px-3 py-2 rounded" required>
        </div>
        <div>
          <label>Documento</label>
          <input type="number" name="DOCUMENTO" value="<?= htmlspecialchars($huesped['DOCUMENTO']) ?>" class="w-full border px-3 py-2 rounded" required>
        </div>
        <div>
          <label>Teléfono del huésped</label>
          <input type="text" name="TELEFONOHUESPED" value="<?= htmlspecialchars($huesped['TELEFONOHUESPED']) ?>" class="w-full border px-3 py-2 rounded">
        </div>
        <div>
          <label>Origen</label>
          <input type="text" name="ORIGEN" value="<?= htmlspecialchars($huesped['ORIGEN']) ?>" class="w-full border px-3 py-2 rounded">
        </div>
        <div>
          <label>Nombre del contacto</label>
          <input type="text" name="NOMBRECONTACTO" value="<?= htmlspecialchars($huesped['NOMBRECONTACTO']) ?>" class="w-full border px-3 py-2 rounded">
        </div>
        <div>
          <label>Teléfono de contacto</label>
          <input type="text" name="TELEFONODECONTACTO" value="<?= htmlspecialchars($huesped['TELEFONODECONTACTO']) ?>" class="w-full border px-3 py-2 rounded">
        </div>
        <div>
          <label>Observaciones</label>
          <textarea name="OBSERVACIONES" class="w-full border px-3 py-2 rounded"><?= htmlspecialchars($huesped['OBSERVACIONES']) ?></textarea>
        </div>
        <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Guardar cambios</button>
      </div>
    </form>
  </div>
</body>
</html>
<?php }

else {
  header("Location: panelAdmin.php");
} ?>
