<?php
include '../config/conexion.php';
$conn = conectarDB();
$sql = "SELECT * FROM empleado";
$resultado = $conn->query($sql);
print_r($resultado);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-500 to-pink-500 min-h-screen flex flex-col items-center">
    

<div class="container mt-4">
    <h2>Gestión de Empleados</h2>
    <form action="agregarEmpleado.php" method="POST">
        <div class="mb-3">
            <label for="empleado_nombre" class="form-label">Nombre completo</label>
            <input type="text" class="form-control" name="empleado_nombre" id="empleado_nombre" required>
        </div>
        <div class="mb-3">
            <label for="usuario" class="form-label">Usuario</label>
            <input type="text" class="form-control" name="usuario" id="usuario" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id="password" required>
        </div>
        <div class="mb-3">
            <select name="rol" id="rol" class="form-select">
                <option value="ADMIN">ADMIN</option>
                <option value="EMPLEADO" selected>EMPLEADO</option>
            </select>
        </div>
        <button type="submit" class="btn btn-info">Agregar</button>
    </form>
</div>
 <!-- Listado de empleados -->
  <div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-xl font-bold mb-4 text-purple-700">Listado de Empleados</h2>
    <div class="overflow-x-auto">
      <table class="min-w-full border text-sm text-left">
        <thead class="bg-purple-100 text-gray-700">
          <tr>
            <th class="px-4 py-2 border">#</th>
            <th class="px-4 py-2 border">Nombre</th>
            <th class="px-4 py-2 border">Usuario</th>
            <th class="px-4 py-2 border">Rol</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($resultado->num_rows> 0): ?>
            <?php while ($row = $resultado->fetch_assoc()): ?>
              <tr class="hover:bg-purple-50">
                <td class="px-4 py-2 border"><?= $row['idEMPLEADO'] ?></td>
                <td class="px-4 py-2 border"><?= htmlspecialchars($row['NOMBRE_COMPLETO']) ?></td>
                <td class="px-4 py-2 border"><?= htmlspecialchars($row['USUARIO']) ?></td>
                <td class="px-4 py-2 border"><?= htmlspecialchars($row['ROL']) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" class="px-4 py-2 text-center text-gray-500">No hay empleados registrados.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  

</body>
</html>