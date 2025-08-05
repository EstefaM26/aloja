<!-- <?php
  require_once("../config/conexion.php");
  $conn = conectarDB();
  $huespedes = $conn->query("SELECT * FROM HUESPED");
?>

<div class="container mt-4">
<h2 class="text-md-start text-center">Gestión de Huéspedes</h2>
   
    <form action="registrar_huesped.php" id="formReserva" method="POST" class="needs-validation" novalidate>
        <div class="row g-3">
             <div class="col-md-6">
                <label for="nombre" class="form-label">Nombre completo</label>
                <input type="text" name="nombre" id="nombre" class="form-control" placeholder="tu nombre" required>                
                <div class="invalid-feedback">Por favor, ingresa el nombre completo.</div>
              </div>

                <div class="col-md-6">
                    <label class="form-label" for="tipodocumento">Tipo de documento</label>
                    <select class="form-select" id="tipodocumento" name="tipodocumento" required>
                        <option value="" selected disabled>Selecciona una opción</option>
                        <option value="tarjeta">TI</option>
                        <option value="cedula">Cédula de ciudadanía</option>
                        <option value="otros">Otro</option>
                    </select>
                    <div class="invalid-feedback">Por favor, selecciona un tipo de documento.</div>
                </div>

        <div class="col-md-6">
            <label for="documento" class="form-label">Documento</label>
            <input type="text" class="form-control" name="documento" id="documento" required pattern="[0-9]{5,15}">            
            <div class="invalid-feedback">Ingresa un documento válido (solo números, entre 5 y 15 dígitos).</div>
        </div>

        <div class="col-md-6">
            <label for="telefono" class="form-label">Teléfono</label>
            <input class="form-control" type="text" name="telefono" id="telefono" placeholder="" required pattern="[0-9]{7,10}">            
            <div class="invalid-feedback">Ingresa un número de teléfono válido (solo números, entre 7 y 10 dígitos).</div>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="ciudad">Ciudad de Origen</label>
            <select class="form-select" id="ciudad" name="ciudad" required>
                <option value="" selected disabled>Seleccione su ciudad</option>
                <option value="Medellin">Medellín</option>
                <option value="Bogotá">Bogotá</option>
                <option value="Cali">Cali</option>
                <option value="Barranquilla">Barranquilla</option>
                <option value="Otra">Otra (Especifique)</option>
            </select>
            <div class="invalid-feedback">Por favor, selecciona una ciudad.</div>
        </div>

        <div class="col-md-6">
            <label for="ciudad_otro" class="form-label">Otra ciudad</label>
            <input type="text" name="ciudad_otro" id="ciudad_otro" class="form-control" placeholder="" disabled>            
            <div class="invalid-feedback">Por favor, especifica la ciudad.</div>
        </div>

        <div class="col-md-6">
            <label for="nombre_contacto" class="form-label">Nombre de contacto de emergencia</label>
            <input class="form-control" type="text" name="nombre_contacto" id="nombre_contacto" placeholder="" required>            
            <div class="invalid-feedback">Ingresa el nombre del contacto de emergencia.</div>
        </div>

        <div class="col-md-6">
            <label for="telefono_contacto">Teléfono de contacto de emergencia</label>
            <input class="form-control" type="text" name="telefono_contacto" id="telefono_contacto" placeholder="" required pattern="[0-9]{7,10}">           
            <div class="invalid-feedback">Ingresa un número de teléfono de contacto válido (solo números, entre 7 y 10 dígitos).</div>
        </div>

        <div class="col-md-6">
            <label for="observaciones" class="form-label">Observaciones</label>
            <textarea class="form-control" aria-label="With textarea" name="observaciones" id="observaciones"></textarea>
        </div>

        <div class="col-12 text-end">
              <button type="submit" class="btn btn-primary mb-2" id="btnGuardar">Guardar huesped</button>
        </div>
          
        </div>       
    </form>
    
      <h3 class="mt-5 mb-3 text-md-start text-center">Listado de Huéspedes</h3>
    <div class="table-responsive">      
    <table class="table table-bordered table-hover align-middle text-center table-sm">
        <thead class="table-light">
            <tr>
                <th>Nombre</th>
                <th>Tipo Documento</th>
                <th>Documento</th>
                <th>Teléfono</th>
                <th>Ciudad</th>
                <th>Contacto</th>
                <th>Tel. Contacto</th>
                <th>Observaciones</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <div class="container mt-4">
<h2 class="text-md-start text-center">Gestión de Huéspedes</h2>
   
    <form action="registrar_huesped.php" id="formReserva" method="POST" class="needs-validation" novalidate>
        <div class="row g-3">
             <div class="col-md-6">
                <label for="nombre" class="form-label">Nombre completo</label>
                <input type="text" name="nombre" id="nombre" class="form-control" placeholder="tu nombre" required>                
                <div class="invalid-feedback">Por favor, ingresa el nombre completo.</div>
              </div>

                <div class="col-md-6">
                    <label class="form-label" for="tipodocumento">Tipo de documento</label>
                    <select class="form-select" id="tipodocumento" name="tipodocumento" required>
                        <option value="" selected disabled>Selecciona una opción</option>
                        <option value="tarjeta">TI</option>
                        <option value="cedula">Cédula de ciudadanía</option>
                        <option value="otros">Otro</option>
                    </select>
                    <div class="invalid-feedback">Por favor, selecciona un tipo de documento.</div>
                </div>

        <div class="col-md-6">
            <label for="documento" class="form-label">Documento</label>
            <input type="text" class="form-control" name="documento" id="documento" required pattern="[0-9]{5,15}">            
            <div class="invalid-feedback">Ingresa un documento válido (solo números, entre 5 y 15 dígitos).</div>
        </div>

        <div class="col-md-6">
            <label for="telefono" class="form-label">Teléfono</label>
            <input class="form-control" type="text" name="telefono" id="telefono" placeholder="" required pattern="[0-9]{7,10}">            
            <div class="invalid-feedback">Ingresa un número de teléfono válido (solo números, entre 7 y 10 dígitos).</div>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="ciudad">Ciudad de Origen</label>
            <select class="form-select" id="ciudad" name="ciudad" required>
                <option value="" selected disabled>Seleccione su ciudad</option>
                <option value="Medellin">Medellín</option>
                <option value="Bogotá">Bogotá</option>
                <option value="Cali">Cali</option>
                <option value="Barranquilla">Barranquilla</option>
                <option value="Otra">Otra (Especifique)</option>
            </select>
            <div class="invalid-feedback">Por favor, selecciona una ciudad.</div>
        </div>

        <div class="col-md-6">
            <label for="ciudad_otro" class="form-label">Otra ciudad</label>
            <input type="text" name="ciudad_otro" id="ciudad_otro" class="form-control" placeholder="" disabled>            
            <div class="invalid-feedback">Por favor, especifica la ciudad.</div>
        </div>

        <div class="col-md-6">
            <label for="nombre_contacto" class="form-label">Nombre de contacto de emergencia</label>
            <input class="form-control" type="text" name="nombre_contacto" id="nombre_contacto" placeholder="" required>            
            <div class="invalid-feedback">Ingresa el nombre del contacto de emergencia.</div>
        </div>

        <div class="col-md-6">
            <label for="telefono_contacto">Teléfono de contacto de emergencia</label>
            <input class="form-control" type="text" name="telefono_contacto" id="telefono_contacto" placeholder="" required pattern="[0-9]{7,10}">           
            <div class="invalid-feedback">Ingresa un número de teléfono de contacto válido (solo números, entre 7 y 10 dígitos).</div>
        </div>

        <div class="col-md-6">
            <label for="observaciones" class="form-label">Observaciones</label>
            <textarea class="form-control" aria-label="With textarea" name="observaciones" id="observaciones"></textarea>
        </div>

        <div class="col-12 text-end">
              <button type="submit" class="btn btn-primary mb-2" id="btnGuardar">Guardar huesped</button>
        </div>
          
        </div>       
    </form>
    
      <h3 class="mt-5 mb-3 text-md-start text-center">Listado de Huéspedes</h3>
    <div class="table-responsive">      
    <table class="table table-bordered table-hover align-middle text-center table-sm">
        <thead class="table-light">
            <tr>
                <th>Nombre</th>
                <th>Tipo Documento</th>
                <th>Documento</th>
                <th>Teléfono</th>
                <th>Ciudad</th>
                <th>Contacto</th>
                <th>Tel. Contacto</th>
                <th>Observaciones</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php while($row = $huespedes->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['NOMBRECOMPLETO']) ?></td>
                <td><?= htmlspecialchars($row['TIPODOCUMENTO']) ?></td>
                <td><?= htmlspecialchars($row['DOCUMENTO']) ?></td>
                <td><?= htmlspecialchars($row['TELEFONOHUESPED']) ?></td>
                <td><?= htmlspecialchars($row['ORIGEN']) ?></td>
                <td><?= htmlspecialchars($row['NOMBRECONTACTO']) ?></td>
                <td><?= htmlspecialchars($row['TELEFONODECONTACTO']) ?></td>
                <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= htmlspecialchars($row['OBSERVACIONES']) ?></td>
                <td>
                    <div class="d-flex flex-wrap justify-content-center gap-2"> 
                    <a href="php/editar_huesped.php?id=<?= $row['idHUESPED'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="php/eliminar_huesped.php?id=<?= $row['idHUESPED'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Desea inhabilitar este huésped?')">Inhabilitar</a>
                   </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>    
    </div>  
</div>

<script>
$(document).ready(function() {
    // Enable/disable 'ciudad_otro' based on 'ciudad' selection
    $('#ciudad').on('change', function() {
        const ciudadOtroField = $('#ciudad_otro');
        if ($(this).val() === 'Otra') {
            ciudadOtroField.prop('disabled', false).attr('required', true);
        } else {
            ciudadOtroField.prop('disabled', true).removeAttr('required').val('');
            // Manually clear validation state if it was previously invalid
            ciudadOtroField.removeClass('is-invalid').removeClass('is-valid');
        }
    });

    // Handle form submission with custom validation
    $('#formReserva').on('submit', function(e) {
        e.preventDefault(); // Prevent default HTML form submission

        const form = this; // The form element
        if (!form.checkValidity()) {
            e.stopPropagation(); // Stop the event if the form is invalid
            // Add Bootstrap's validation classes to show feedback
            $(form).addClass('was-validated');
            // Scroll to the first invalid field
            $('html, body').animate({
                scrollTop: $('.form-control:invalid, .form-select:invalid').first().offset().top - 100
            }, 500);
            return; // Exit if form is invalid
        }

        // If the form is valid, proceed with AJAX
        $(form).removeClass('was-validated'); // Remove validation classes before AJAX

        var datos = $(form).serialize(); // Serialize the form data

        $.ajax({
            url: 'registrar_huesped.php',
            type: 'POST',
            data: datos,
            success: function(respuesta) {
                let res;
                try {
                    res = JSON.parse(respuesta);
                } catch (e) {
                    Swal.fire({
                        title: 'Error de Respuesta',
                        text: 'Hubo un problema al procesar la respuesta del servidor. Intente de nuevo.',
                        icon: 'error'
                    });
                    console.error("Error parsing JSON:", e);
                    console.error("Raw response:", respuesta);
                    return;
                }

                if (res.success) {
                    Swal.fire({
                        title: '¡Registro exitoso!',
                        text: 'El huésped fue registrado correctamente.',
                        icon: 'success',
                        confirmButtonText: 'Aceptar'
                    });

                    let h = res.data;
                    let nuevaFila = `
                        <tr>
                            <td>${h.NOMBRECOMPLETO}</td>
                            <td>${h.TIPODOCUMENTO}</td>
                            <td>${h.DOCUMENTO}</td>
                            <td>${h.TELEFONOHUESPED}</td>
                            <td>${h.ORIGEN}</td>
                            <td>${h.NOMBRECONTACTO}</td>
                            <td>${h.TELEFONODECONTACTO}</td>
                            <td>${h.OBSERVACIONES}</td>                            
                            <div>
                            </div class="d-flex flex-wrap justify-content-center gap-2">
                                <a href="php/editar_huesped.php?id=${h.idHUESPED}" class="btn btn-warning btn-sm">Editar</a>
                                <a href="php/eliminar_huesped.php?id=${h.idHUESPED}" class="btn btn-danger btn-sm" onclick="return confirm('¿Desea inhabilitar este huésped?')">Inhabilitar</a>
                            </div>
                        </tr>
                    `;
                    $('table tbody').append(nuevaFila);
                    form.reset(); // Reset the form
                    $('#ciudad_otro').prop('disabled', true).removeAttr('required'); // Disable 'Otra ciudad' and remove required
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: res.message || 'Ocurrió un error inesperado al registrar el huésped.',
                        icon: 'error'
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    title: 'Error de Conexión',
                    text: 'No se pudo comunicar con el servidor. Verifique su conexión.',
                    icon: 'error'
                });
                console.error("AJAX Error:", status, error, xhr);
            }
        });
    });

    // Real-time validation for each input and select field
    // Add Bootstrap validation classes on blur and input for text fields
    $('input[type="text"], input[type="number"], textarea').on('input blur', function() {
        const input = $(this)[0]; // Get the native DOM element
        if (input.checkValidity()) {
            $(this).addClass('is-valid').removeClass('is-invalid');
        } else {
            $(this).addClass('is-invalid').removeClass('is-valid');
        }
    });

    // Add Bootstrap validation classes on change for select fields
    $('select').on('change', function() {
        const select = $(this)[0]; // Get the native DOM element
        if (select.checkValidity()) {
            $(this).addClass('is-valid').removeClass('is-invalid');
        } else {
            $(this).addClass('is-invalid').removeClass('is-valid');
        }
    });

    // Special handling for 'ciudad_otro' required state
    $('#ciudad_otro').on('input blur', function() {
        if ($('#ciudad').val() === 'Otra') {
            const input = $(this)[0];
            if (input.checkValidity()) {
                $(this).addClass('is-valid').removeClass('is-invalid');
            } else {
                $(this).addClass('is-invalid').removeClass('is-valid');
            }
        }
    });

});

</script>
<script src="../js/validaciones.js"></script>
<script>
    inicializarValidacionHuespedes()
</script> -->


<?php
require_once("../config/conexion.php");
$conn = conectarDB();
$huespedes = $conn->query("SELECT * FROM HUESPED");
?>

<div class="container mt-4">
    <h1 class="text-md-start text-center">Gestión de Huéspedes</h1>

    <form action="registrar_huesped.php" id="formReserva" method="POST" class="needs-validation" novalidate>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="nombre" class="form-label">Nombre completo</label>
                <input type="text" name="nombre" id="nombre" class="form-control" placeholder="tu nombre" required>
                <div class="invalid-feedback">Por favor, ingresa el nombre completo.</div>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="tipodocumento">Tipo de documento</label>
                <select class="form-select" id="tipodocumento" name="tipodocumento" required>
                    <option value="" selected disabled>Selecciona una opción</option> <option value="tarjeta">TI</option>
                    <option value="cedula">Cédula de ciudadanía</option>
                    <option value="otros">Otro</option>
                </select>
                <div class="invalid-feedback">Por favor, selecciona un tipo de documento.</div>
            </div>

            <div class="col-md-6">
                <label for="documento" class="form-label">Documento</label>
                <input type="text" class="form-control" name="documento" id="documento" required pattern="[0-9]{5,15}">
                <div class="invalid-feedback">Ingresa un documento válido (solo números, entre 5 y 15 dígitos).</div>
            </div>

            <div class="col-md-6">
                <label for="telefono" class="form-label">Teléfono</label>
                <input class="form-control" type="text" name="telefono" id="telefono" placeholder="" required pattern="[0-9]{7,10}">
                <div class="invalid-feedback">Ingresa un número de teléfono válido (solo números, entre 7 y 10 dígitos).</div>
            </div>

            <div class="col-md-6">
                <label for="nombre_contacto" class="form-label">Nombre de contacto de emergencia</label>
                <input class="form-control" type="text" name="nombre_contacto" id="nombre_contacto" placeholder="" required>
                <div class="invalid-feedback">Ingresa el nombre del contacto de emergencia.</div>
            </div>

            <div class="col-md-6">
                <label for="telefono_contacto">Teléfono de contacto de emergencia</label>
                <input class="form-control" type="text" name="telefono_contacto" id="telefono_contacto" placeholder="" required pattern="[0-9]{7,10}">
                <div class="invalid-feedback">Ingresa un número de teléfono de contacto válido (solo números, entre 7 y 10 dígitos).</div>
            </div>

            <div class="col-md-6">
                <label for="observaciones" class="form-label">Observaciones</label>
                <textarea class="form-control" aria-label="With textarea" name="observaciones" id="observaciones"></textarea>
            </div>

            <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary mb-2" id="btnGuardar">Guardar huesped</button>
            </div>

        </div>
    </form>

    <h3 class="mt-5 mb-3 text-md-start text-center">Listado de Huéspedes</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center table-sm">
            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Tipo Documento</th>
                    <th>Documento</th>
                    <th>Teléfono</th>
                    <th>Contacto</th>
                    <th>Tel. Contacto</th>
                    <th>Observaciones</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php while($row = $huespedes->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['NOMBRECOMPLETO']) ?></td>
                        <td><?= htmlspecialchars($row['TIPODOCUMENTO']) ?></td>
                        <td><?= htmlspecialchars($row['DOCUMENTO']) ?></td>
                        <td><?= htmlspecialchars($row['TELEFONOHUESPED']) ?></td>
                        <td><?= htmlspecialchars($row['NOMBRECONTACTO']) ?></td>
                        <td><?= htmlspecialchars($row['TELEFONODECONTACTO']) ?></td>
                        <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($row['OBSERVACIONES']) ?>"><?= htmlspecialchars($row['OBSERVACIONES']) ?></td>
                        <td>
                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                <a href="editar_huesped.php?id=<?= $row['idHUESPED'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="eliminar_huesped.php?id=<?= $row['idHUESPED'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Desea inhabilitar este huésped?')">Inhabilitar</a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="../js/validaciones.js"></script>

<script>
    // Call the specific validation function for this form
    inicializarValidacionHuespedes(); 
</script>