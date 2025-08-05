<?php
include '../config/conexion.php';
$conn = conectarDB();
$sql = "SELECT * FROM habitaciones";
$resultado = $conn->query($sql);
?>

<div class="container-fluid p-4" id="contenido" style="flex-grow: 1;">
                <h2>Gestión de pagos</h2>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre del Huésped</th>
                            <th>Fecha de pago</th>
                            <th>Estado de pago</th>
                            <th>Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Juan Pérez</td>
                            <td>22/04/2025</td>
                            <td><span class="badge bg-success">Confirmado</span></td>
                            <td>$150</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>María López</td>
                            <td>21/02/2025</td>
                            <td><span class="badge bg-warning">Pendiente</span></td>
                            <td>$100</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Maríangel Cardona</td>
                            <td>15/04/2025</td>
                            <td><span class="badge bg-warning">Pendiente</span></td>
                            <td>$200</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Julian Uribe</td>
                            <td>1/01/2025</td>
                            <td><span class="badge bg-success">Confirmado</span></td>
                            <td>$75</td>
                        </tr>
                    </tbody>
                </table>
            </div>