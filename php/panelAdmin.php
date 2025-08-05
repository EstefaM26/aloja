<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>





    <style>
        .sidebar {

            background-color: rgba(180, 39, 152, 0.66);

        }

        .nav-link:hover {
            background-color: rgba(234, 150, 217, 0.66);


        }

        .card:hover {
            transform: scale(1.05);
            transition: transform 0.3s ease;
        }

        .nav-link {
            color: white;
        }

        .nav-link:hover {
            color: rgba(0, 0, 0, 0.66);


        }
    </style>



</head>

<body>
    <?php session_start(); ?>
    <div class="d-flex">
        <!-- Sidebar -->

        <nav class="sidebar text-dark vh-100 p-5" style="width: 500px; font-size: 1.2rem;">
            <div class="relative">
                <i class="fas fa-bell cursor-pointer" onclick="mostrarNotificaciones()"></i>
                <span id="notificationCount" class="absolute top-0 right-0 bg-red-500 text-white text-xs rounded-full px-1 hidden">0</span>
            </div>
            <h4 class="text-center">Admin Panel</h4>
            <p class="text-center">Bienvenido, <?php echo $_SESSION['usuario'] ?? 'Usuario'; ?></p>
            <hr class="text-dark">
            <ul class="nav flex-column">
                <li class="nav-item">

                    <a href="#" class="sidebar nav-link text-white" onclick="cargarContenido('inicio')">
                        <i class="bi bi-door-closed"></i> Inicio
                    </a>
                </li>
                <br>
                <li class="nav-item">
                    <a href="#" class="sidebar nav-link text-white" onclick="cargarContenido('habitaciones.php')">
                        <i class="bi bi-door-closed"></i> Habitaciones
                    </a>
                </li>
                <br>
                <li class="nav-item">
                    <a href="#" class="sidebar nav-link text-white" onclick="cargarContenido('huespedes.php')">
                        <i class="bi bi-people"></i> Huéspedes
                    </a>
                </li>
                <br>
                <li class="nav-item">
                    <a href="#" class="sidebar nav-link text-white" onclick="cargarContenido('empleados.php')">
                        <i class="bi bi-person-badge"></i> Empleados
                    </a>
                </li>
                <br>
                <li class="nav-item">
                    <a href="#" class="sidebar nav-link text-white" onclick="cargarContenido('crear_factura.php')">
                        <i class="bi bi-cash-stack"></i> Gestión de Pagos
                    </a>
                </li>
                <br>
                <li class="nav-item">
                    <a href="#" class="sidebar nav-link text-white" onclick="cargarContenido('reportes.php')">
                        <i class="bi bi-info-lg"></i> Reportes
                    </a>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link text-danger">
                        <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Contenido -->

        <div class="container-fluid p-4" id="contenido" style="flex-grow: 1; box-shadow: 0 0 10px rgba(211, 25, 177, 0.66); border-radius: 10px; margin: 20px;">



            <div class="container-fluid p-2" id="contenido" style="flex-grow: 1;">
                <h2>Bienvenido, <?php echo $_SESSION['usuario'] ?? 'Usuario'; ?></h2>
                <p>Hoy es <?php echo date('d/m/Y'); ?>.</p>
                <div class="row">

                    <div class="col-md-3">
                        <div class="card text-dark bg-success mb-3">
                            <div class="card-header text-center"><a href="#" class="sidebar nav-link text-black bg-success" onclick="cargarContenido('habitaciones.php')">
                                    <i class="bi bi-door-closed"></i> Habitaciones
                                </a></div>
                            <div class="card-body">
                                <h5 class="card-title">Habitaciones</h5>
                                <p class="card-text">Habitación 201, Disponible</p>
                                <p class="card-text">Habitación 202, Ocupada</p>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-dark bg-primary mb-3">
                            <div class="card-header text-center"><a href="#" class="sidebar nav-link text-black bg-primary" onclick="cargarContenido('huespedes.php')">
                                    <i class="bi bi-people"></i> Huéspedes
                                </a></div>
                            <div class="card-body">
                                <h5 class="card-title">Registro</h5>
                                <p class="card-text">Juan, Habitación 505</p>
                                <p class="card-text">Maria, Habitación 501</p>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-dark bg-warning mb-3">
                            <div class="card-header text-center"><a href="#" class="sidebar nav-link text-black bg-warning" onclick="cargarContenido('empleados.php')">
                                    <i class="bi bi-person-badge"></i> Empleados
                                </a></div>
                            <div class="card-body">
                                <h5 class="card-title">Horarios</h5>
                                <p class="card-text">Turnos</p>
                                <p class="card-text">Descansos</p>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-dark bg-danger mb-3">
                            <div class="card-header text-center"><a href="#" class="sidebar nav-link text-black bg-danger" onclick="cargarContenido('reportes.php')">
                                    <i class="bi bi-info-lg"></i> Reportes
                                </a></div>
                            <div class="card-body">
                                <h5 class="card-title">Pagos</h5>
                                <p class="card-text">Habitación 302, Pago</p>
                                <p class="card-text">Habitación 101, Pendiente</p>

                            </div>

                        </div>
                    </div>



                    <!-- Tarjetas de resumen -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                        <div class="card bg-white p-4 rounded-xl shadow hover:shadow-lg transition">
                            <p class="text-sm text-gray-500">Habitaciones</p>
                            <h2 class="text-2xl font-bold bg-text-primary-600">15</h2>
                        </div>
                        <div class="card bg-white p-4 rounded-xl shadow hover:shadow-lg transition">
                            <p class="text-sm text-gray-500">Reservas activas</p>
                            <h2 class="text-2xl font-bold text-green-600">5</h2>
                        </div>
                        <div class="card bg-white p-4 rounded-xl shadow hover:shadow-lg transition">
                            <p class="text-sm text-gray-500">Clientes registrados</p>
                            <h2 class="text-2xl font-bold text-yellow-600">10</h2>
                        </div>
                        <div class="card bg-white p-4 rounded-xl shadow hover:shadow-lg transition">
                            <p class="text-sm text-gray-500">Ingresos este mes</p>
                            <h2 class="text-2xl font-bold text-purple-600">$500.000</h2>
                        </div>
                    </div>

                    <!-- Tabla de reservas recientes -->
                    <div class="bg-white p-4 rounded-xl shadow">
                        <h2 class="text-xl font-semibold mb-4">Últimas Reservas</h2>
                        <div class="overflow-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 text-gray-600 text-sm uppercase">
                                        <th class="px-4 py-2">Cliente</th>
                                        <th class="px-4 py-2">Habitación</th>
                                        <th class="px-4 py-2">Entrada</th>
                                        <th class="px-4 py-2">Salida</th>
                                        <th class="px-4 py-2">Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-2">Juan Pérez</td>
                                        <td class="px-4 py-2">Suite 203</td>
                                        <td class="px-4 py-2">01/07/2025</td>
                                        <td class="px-4 py-2">05/07/2025</td>
                                        <td class="px-4 py-2 text-green-600 font-semibold">Confirmada</td>
                                    </tr>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-2">María López</td>
                                        <td class="px-4 py-2">Deluxe 101</td>
                                        <td class="px-4 py-2">03/07/2025</td>
                                        <td class="px-4 py-2">06/07/2025</td>
                                        <td class="px-4 py-2 text-yellow-500 font-semibold">Pendiente</td>
                                    </tr>
                                    <!-- Puedes agregar más registros dinámicamente -->
                                </tbody>
                            </table>
                        </div>
                    </div>



                </div>
            </div>



        </div>




        <script>
            const urlParams = new URLSearchParams(window.location.search);
            const seccion = urlParams.get('seccion');
            console.log(seccion);
            if (seccion === 'habitaciones') {
                cargarContenido('habitaciones.php');
            }
        </script>

    </div>

    <script>
        function cargarContenido(pagina) {
            $("#contenido").load(pagina);
        }
        $(document).ready(function() {
            const params = new URLSearchParams(window.location.search);
            const seccion = params.get('seccion');
            if (seccion) {
                cargarContenido(seccion + ".php");
            }
        });
    </script>
    <script>
        function mostrarNotificaciones() {
            const panel = document.getElementById("notificationPanel");
            panel.classList.toggle("d-none");
        }

        function cargarNotificaciones() {
            $.get("php/obtener_notificaciones.php", function(data) {
                const notificaciones = JSON.parse(data);
                const notificationList = $("#notificationList");
                notificationList.empty();

                if (notificaciones.length > 0) {
                    $("#notificationCount").removeClass("d-none").text(notificaciones.length);
                    notificaciones.forEach(notificacion => {
                        notificationList.append(`
                    <li class="list-group-item">${notificacion.mensaje}</li>
                `);
                    });
                } else {
                    $("#notificationCount").addClass("d-none");
                    notificationList.append(`<li class="list-group-item text-center">No hay notificaciones nuevas.</li>`);
                }
            });
        }
    </script>


</body>

</html>