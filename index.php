<?php
include 'config/conexion.php';
$conn = conectarDB();

$sql = "SELECT * FROM HABITACION";
$result = $conn->query($sql);
if (!$result) {
    die("Error en la consulta: " . $conn->error);
}
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hotel Aloja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">


    <style>
        body {
            background-image: url('img/hospedaje.avif');
            background-position: cover;
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;

        }



        #navegador {
            background-color: rgba(62, 220, 220, 0);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(190, 17, 170, 0.15);
        }

        .navbar .container-fluid {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }



        .navbar-nav {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            width: 100%;
            gap: 1.5rem;
        }



        .nav-link {
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
            font-size: larger;
            color: rgb(255, 255, 255);
            margin-top: 0;
            background-color: none;
            padding: 0.5rem 1rem;
            transition: color 0.2s;
        }

        .nav-link:hover {
            color: rgb(229, 42, 195);
        }

        .logo {
            margin-right: 1rem;
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 60px;
            border-radius: 50%;
        }

        .navbar .btn,
        .navbar .bi-person {
            margin-left: 1rem;
        }

        .navbar .col-md-1.p-2 {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-left: 1rem;
        }

        @media (max-width: 991.98px) {
            .navbar-nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }



            .navbar .container-fluid {
                flex-direction: column;
                align-items: flex-start;
            }

            .navbar .col-md-1.p-2 {
                margin-left: 0;
                margin-top: 0.5rem;
            }
        }

        ul {
            list-style: none;
        }

        @media (max-width: 768px) {
            .carousel-item img {
                height: 300px;
            }
        }





        #inicio {
            --glow-color: rgb(217, 176, 255);
            --glow-spread-color: rgba(191, 123, 255, 0.781);
            --enhanced-glow-color: rgb(231, 206, 255);
            --btn-color: rgb(100, 61, 136);
            border: .25em solid var(--glow-color);
            padding: 0.5em 1.5em;
            color: var(--glow-color);
            font-size: 15px;
            font-weight: bold;
            background-color: var(--btn-color);
            border-radius: 1em;
            outline: none;
            box-shadow: 0 0 1em .25em var(--glow-color),
                0 0 4em 1em var(--glow-spread-color),
                inset 0 0 .75em .25em var(--glow-color);
            text-shadow: 0 0 .5em var(--glow-color);
            position: relative;
            transition: all 0.3s;
            margin: 0;
            align-self: center;
            height: 40px;
            display: flex;
            align-items: center;
        }

        #inicio::after {
            pointer-events: none;
            content: "";
            position: absolute;
            top: 120%;
            left: 0;
            height: 100%;
            width: 100%;
            background-color: var(--glow-spread-color);
            filter: blur(2em);
            opacity: .7;
            transform: perspective(1.5em) rotateX(35deg) scale(1, .6);
        }

        #inicio:hover {
            color: var(--btn-color);
            background-color: var(--glow-color);
            box-shadow: 0 0 1em .25em var(--glow-color),
                0 0 4em 2em var(--glow-spread-color),
                inset 0 0 .75em .25em var(--glow-color);
        }

        #inicio:active {
            box-shadow: 0 0 0.6em .25em var(--glow-color),
                0 0 2.5em 2em var(--glow-spread-color),
                inset 0 0 .5em .25em var(--glow-color);
        }

        /* Asegura que el botón esté alineado con los items del navbar */


        #inicio {
            margin-left: 1.5rem;
        }

        #usuario:focus+label,
        #password:focus+label {
            display: none;
        }

        #usuario,
        #password {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            color: #222;
            background-image: none;
        }

        h1 {
            color: hsl(0, 26.30%, 92.50%);
            display: flex;
            justify-content: center;
            margin-top: 320px;
            font-size: 120px;
            align-items: center;
            text-shadow: 2px 2px 4px rgba(184, 78, 192, 0.64);
            font-family: ink free;
        }

        h2 {
            color: #fff;
            text-align: center;
            margin-top: 50px;

        }

        #footer {
            background-color: rgba(195, 208, 208, 0);
            color: white;
            text-shadow: 2px 2px 4px rgba(184, 78, 192, 0.64);


        }

        #habitaciones {
            margin-top: 70px;
            color: aliceblue;
        }

        #usuario,
        #password {
            border: none !important;
            /* Elimina los bordes */
            outline: none !important;
            /* Elimina el borde del foco */
            box-shadow: none !important;
            /* Evita sombras */
        }

        #usuario:focus,
        #password:focus {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
        }

        #tarjetas {
            .tarjeta {
                background: rgb(220, 169, 216);
                border-radius: 10px;
                /* Bordes redondeados */
                box-shadow: 0 14px 28px rgba(246, 67, 234, 0.5), 0 10px 10px rgba(0, 0, 0, 0.22);
                /* Sombra */
                margin: 50px;
                padding: 5px;
                text-align: center;
                transition: transform 0.3s;
                /* Transición para el hover */
                width: 250px;
                /* Ancho fijo para las tarjetas */

            }

            .tarjeta:hover {
                transform: translateY(-5px);
                /* Efecto de elevación al pasar el mouse */
            }

            .tarjeta img {
                max-width: 100%;
                /* Asegurarse de que la imagen no exceda el ancho de la tarjeta */
                border-radius: 10px;
                /* Bordes redondeados para la imagen */
            }

            .tarjeta h3 {
                color: #0c0c0c;
                /* Color verde para el título */
            }

            .tarjeta p {
                color: rgb(2, 2, 2);
                /* Color gris para la descripción */
            }

            #tarjetas {
                padding: 20px;
            }

            .contenedor {
                display: flex;

                flex-wrap: wrap;

            }


        }
    </style>



</head>

<body>


    <nav class="navbar navbar-expand-lg " id="navegador" ">
        <div class=" container-fluid">
        <img src="img/logo.png" href="index.php" alt="logo" width="15%" class="me-3 rounded-5">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse " id="navbarNavDropdown">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link " aria-current="page" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="#habitaciones">Habitaciones</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="#tarjetas">Servicios </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="#footer">Contacto</a>
                </li>
                </li>


                <button class="btn text-white d-none d-md-block me-3 ms-3" id="inicio" style="background-color: rgba(211, 74, 224, 0.43);" data-bs-toggle="modal" data-bs-target="#loginModal">
                    Iniciar Sesión
                </button>

                <button class="btn d-md-none me-3 ms-3" data-bs-toggle="modal" data-bs-target="#loginModal">
                    <i class="bi bi-person"></i>
                </button>

        </div>



        </div>
        </div>
        <div class="col-md-1 p-2 col-lg-2 col-xl-2 col-xxl-2">


            <a href="https://www.whatsapp.com" target="_blank" class="text-white me-3">
                <i class="bi bi-whatsapp" style="font-size: 1.5rem;"></i>
            </a>
            <a href="https://www.facebook.com" target="_blank" class="text-white me-3">
                <i class="bi bi-facebook" style="font-size: 1.5rem;"></i>
            </a>
            <a href="https://www.instagram.com" target="_blank" class="text-white me-3">
                <i class="bi bi-instagram" style="font-size: 1.5rem;"></i>
            </a>
            <!-- <a href="" target="_blank" class="text-white me-3">
                <i class="bi bi-geo-alt-fill"></i> -->
        </div>
        </div>
        </div>
        </div>
    </nav>
    <div>
        <h1>A l o j a</h1>
    </div>


    <div class="container mt-4" id="habitaciones" style="box-shadow: inset 0px 4px 10px rgba(233, 221, 233, 0.59); border-radius: 20px; padding: 20px; font-size: 20px; font-style: italic; color: rgb(255, 255, 255); margin-top: 600px;">
        <h2>Habitaciones Disponibles</h2>
        <br>
        <div class="row">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-4 my-1 nowrap ">
                    <div class="card border-3  shadow-sm shadow-lg p-3 mb-5 bg- rounded width: 100%;" style="box-shadow: 0 0 10px rgba(239, 246, 246, 0.67); ">
                        <img src="php/<?= $row['IMAGEN'] ?>" class="card-img-top" width="200" alt="Habitación">
                        <div class="card-body text-black">
                            <h5 class="card-title"><?php echo $row['NOMBRE']; ?></h5>
                            <p class="card-text">Capacidad: <?php echo $row['CAPACIDAD']; ?> personas</p>
                            <!-- <a href="#verMasModal" class="btn btn-info" data-bs-target="#verMasModal">ver más</a> -->
                            <a href="#verMasModal" class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#verMasModal" style="background-color: purple ;">Ver más</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>


    <h2>Servicios Incluidos</h2>
    <div class="contenedor">
        <div id="tarjetas">
            <div class="contenedor">
                <div class="tarjeta">
                    <br>
                    <h5>WIFI</h5>
                    <i class="bi bi-wifi" style="font-size: 2.5rem;"></i></i>
                </div>
                <div class="tarjeta">
                    <br>
                    <h5>Cocina</h5>
                    <i class="bi bi-fork-knife" style="font-size: 2.5rem;"></i>
                </div>
                <div class="tarjeta">
                    <br>
                    <h5>Aire Acondicionado</h5>
                    <i class="bi bi-snow" style="font-size: 2.5rem;"></i>
                </div>
                <div class="tarjeta">
                    <br>
                    <h5>Televisión</h5>
                    <i class="bi bi-tv" style="font-size: 2.5rem;"></i>

                </div>
            </div>
        </div>
    </div>

    <h2>Servicios Adicionales</h2>
    <div class="contenedor">
        <div id="tarjetas">
            <div class="contenedor">
                <div class="tarjeta">
                    <br>
                    <h5>Servicio de Limpieza</h5>
                    <i class="bi bi-door-closed" style="font-size: 2.5rem;"></i>
                </div>
                <div class="tarjeta">
                    <br>
                    <h5>Lavanderia</h5>
                    <i class="bi bi-basket2" style="font-size: 2.5rem;"></i>
                </div>
                <div class="tarjeta">
                    <br>
                    <h5>Parqueadero</h5>
                    <i class="bi bi-p-circle" style="font-size: 2.5rem;"></i>
                </div>
                <div class="tarjeta">
                    <br>
                    <h5>Transporte</h5>
                    <i class="bi bi-taxi-front" style="font-size: 2.5rem;"></i>

                </div>
            </div>
        </div>
    </div>



    <div class="container" id="sobre" style="box-shadow: inset 0px 4px 10px rgba(235, 228, 237, 0.3); border-radius: 20px; padding: 20px; font-size: 20px; font-style: italic; color: rgb(241, 240, 240); margin-top: 60px;">
        <h2>Sobre Nosotros - Aloja</h2>
        <p>" En Aloja, nos especializamos en crear experiencias inolvidables para nuestros huéspedes. Somos una empresa de alojamiento comprometida con brindar comodidad, calidad y un servicio excepcional, donde cada detalle importa.</p>
        <p> Nuestro objetivo es mucho más que ofrecer un lugar donde hospedarse; queremos que te sientas como en casa, mientras exploras nuevos destinos. Ya sea que viajes por negocios, vacaciones o simplemente busques un escape, en Aloja encontrarás un refugio diseñado para satisfacer todas tus necesidades." </p>
        <p> - Hacemos que nuestros huéspedes se sientan en familia.

        <p> - Nos esforzamos por superar expectativas en cada detalle.</p>

        <p>- Siempre buscamos mejorar la experiencia de nuestros clientes.</p>

        <p>- Comprometidos con el cuidado del medio ambiente.</p>
        <p> -Nuestras reservas son por medio de nuestra linea de whatsapp o llamada telefonica, Nosotros le ayudamos a que su proceso sea más fácil</p>
    </div>
    <br>
    <!-- Footer con mapa, contacto y redes sociales -->
    <footer class=" text-white mt-3 p-4" id="footer" style="background-color: rgba(62, 220, 220, 0); font-size: 20px; ">
        <div class="container">
            <div class="row">
                <!-- Mapa -->
                <div class="col-md-4">
                    <h5>Ubicación</h5>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1986.112618630545!2d-75.58977246560552!3d6.276504230257294!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e44296a365b3283%3A0x1234567890abcdef!2sSENA%20Pedregal!5e0!3m2!1ses!2sco!4v1618803574898"
                        width="90%"
                        height="150"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy">
                    </iframe>
                </div>
                <!-- Contacto y Redes Sociales -->
                <div class="col-md-6 p-2" style="display: flex; flex-direction: row; align-items: center; justify-content: space-between; box-shadow: 0 0 10px rgba(239, 246, 246, 0.64); border-radius: 10px; padding: 20px;">
                    <div>
                        <h4>Contacto</h4>
                        <p><i class="bi bi-envelope"></i> Correo: hotel_aloja@gmail.com</p>
                        <p><i class="bi bi-telephone"></i> Teléfono: +57 123 456 7890</p>
                    </div>
                    <div class="mt-3">
                        <h4>Síguenos</h4>
                        <a href="https://www.facebook.com" target="_blank" class="text-white me-3">
                            <i class="bi bi-facebook" style="font-size: 1.5rem;"></i>
                        </a>
                        <a href="https://www.instagram.com" target="_blank" class="text-white me-3">
                            <i class="bi bi-instagram" style="font-size: 1.5rem;"></i>
                        </a>
                        <a href="https://www.twitter.com" target="_blank" class="text-white">
                            <i class="bi bi-twitter" style="font-size: 1.5rem;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>



    </div>
    <!-- Modal de Inicio de Sesión -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: none; border: none; box-shadow: none;">
                <div class="modal-header border-0" style="background: none;">
                    <h5 class="modal-title w-100 text-center" id="loginModalLabel" style="color:rgb(196, 203, 203); font-weight: bold; letter-spacing: 1px;">
                        <i class="bi bi-person-circle me-2"></i>Iniciar Sesión
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter: brightness(0.8);"></button>
                </div>
                <div class="modal-body p-4" style="background: rgba(255, 255, 255, 0.21); border-radius: 1.5rem; box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.10); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.10);">
                    <form action="php/login.php" method="post">
                        <div class="form-floating mb-3">
                            <label for="usuario" style="color:rgb(10, 11, 11);">
                                <i class="bi bi-person-square "></i>Usuario</label>
                            <input class="form-control" type="text" name="usuario" id="usuario" placeholder="Usuario" required style="background: rgba(234, 52, 216, 0.34); border-radius: 1rem; color: #222; background-image: none;">
                        </div>

                        <div class="form-floating mb-3">
                            <label for="password" style="color:rgb(10, 10, 10);">
                                <i class="bi bi-lock-fill "></i>Contraseña</label>
                            <input class="form-control" type="password" name="password" id="password" placeholder="••••••••" required style="background: rgba(202, 42, 180, 0.26); border-radius: 1rem; color: #222; background-image: none;">
                        </div>

                        <button class="btn w-100" style="background: linear-gradient(90deg,rgba(198, 36, 181, 0.7) 0%,rgb(174, 123, 176) 100%); color: #fff; font-weight: bold; border-radius: 1rem; box-shadow: 0 2px 8px rgba(62, 220, 220, 0.95); transition: background 0.2s;">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Ingresar
                        </button>
                    </form>
                    <div class="text-center mt-3">
                        <small style="color:rgb(0, 0, 0);">¿Olvidaste tu contraseña?<a href="#" style="color:rgb(23, 23, 23); text-decoration: underline;">Recupérala aquí</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>

    <div class="modal" tabindex="-1" id="verMasModal" style="box-shadow: 0 0 10px rgba(239, 246, 246, 0.41); justify-content: center; align-items: center;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">habitación 101</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Capacidad:</strong> 2 personas</p>
                    <p><strong>Descripción:</strong> Habitación cómoda y acogedora.</p>
                </div>
                <div class="modal-footer" style="justify-content: center; background: rgba(204, 161, 201, 0.8);">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>

                </div>
            </div>
        </div>
    </div>

    <style>
        /* Estilo del modal con imagen de fondo */


        /* Botón "Cerrar" */
        .btn-close {
            filter: brightness(0.8);
            /* Suaviza el color del botón */
        }

        /* Animación para una experiencia más fluida */
        /* .modal.fade .modal-dialog {
            transition: transform 0.3s ease-out, opacity 5s ease-out;
        } */
    </style>


    </div>
    <?php $conn->close(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmarEliminacion(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡Esta acción no se puede deshacer!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
            }).then((result) => {
                if (result.isConfirmed) {
                    console.log("Redirigiendo a eliminar_habitacion.php?id=" + id);
                    window.location.href = 'eliminar_habitacion.php?id=' + id;
                } else {
                    Swal.fire('Cancelado', 'La acción ha sido cancelada.', 'info');
                }
            });
        }
    </script>
</body>

</html>