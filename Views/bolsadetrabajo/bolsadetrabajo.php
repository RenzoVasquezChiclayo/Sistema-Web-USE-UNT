<?php head($data); ?>
<?php obj($data); ?>

<style>
    .contedorlinkbolsa {
        max-width: 100%;
        margin: auto;
    }

    @media (min-width: 800px) {
        .contedorlinkbolsa {
            max-width: 900px;
            margin: auto;
        }
    }

    @media (min-width: 1024px) {
        .contedorlinkbolsa {
            max-width: 1200px;
            margin: auto;
        }
    }

    .contenedor {
        max-width: 1200px;
        margin: auto;
    }

    .listempleos {
        min-height: 60vh;
        max-height: 60vh;
        overflow-y: auto;
    }

    .callout.callout-danger {
        border-left-color: #12377b;

    }

    .callout {
        border-radius: 0.25rem;
        box-shadow: 0 1px 3px rgb(0 0 0 / 12%), 0 1px 2px rgb(0 0 0 / 24%);
        background-color: #fff;
        border-left: 5px solid #e9ecef;
        margin-bottom: 1rem;
        padding: 1rem;
    }

    .contenedor_ofertas_curos {
        width: 1000px;
        display: grid;
        grid-template-columns: auto auto auto;
        /* Ajusta el número de columnas según tus necesidades */
        margin: auto;
        column-gap: 20px;
        grid-auto-rows: auto;
    }

    .img_egresados {
        width: 315px;
    }

    .img_empleo_curso {
        width: 315px;
    }

    .img_empleo_curso:hover {
        transition: 2s;
        width: 330px;
    }

    .fondo {
        min-width: max-content;
        padding: 5px
    }

    .iconosPlaforma {
        height: 50px;
        width: 50px;
    }

    .cuadro_enlace {
        min-width: 270px;
        min-height: 145px;
    }

    .publica_oferta {
        max-width: 420px;
        padding-right: 57px;
    }
</style>
<br><br><br>
<div class="container">

    <div class="row">
        <div class="col-md-4">
            <a target="_blank" href="<?= base_url(); ?>/bolsadetrabajo/desarrollo_personal" class="">
                <div class="col-8 col-md-3 col-lg-3  fondo cuadro_enlace" data-aos="flip-up">
                    <div class="col-12 text-right col-md-12">
                        <h1 class="mostaza "><i class="fas fa-globe-americas"></i></h1>
                    </div>
                    <div class="col-12 text-left col-md-12">
                        <h5 class="">POTENCIA <br>TU EMPLEABILIDAD</h5>
                    </div>
                </div>
            </a>
            <br>
            <a target="_blank" href="<?= base_url(); ?>/solicitudempleo" class="">
                <div class="col-8 col-md-3 col-lg-3  fondo cuadro_enlace" data-aos="flip-up">
                    <div class="col-12 text-right col-md-12">
                        <img class="iconosPlaforma" src="<?= media(); ?>/archivos/home/publicar_oferta.png" alt="">
                    </div>
                    <div class="col-md-12 text-left cuadro_texto">
                        <h5 class="">PUBLICA <br>TU OFERTA LABORAL</h5>
                    </div>
                </div>
            </a>

        </div>

        <div class="col-md-4">
            <div class="cursos_empleabilidad imagen_egresados" data-aos="fade-up">
                <img class="img_egresados" src="<?= media(); ?>/archivos/bolsa_de_trabajo/egresados.png" alt="">
            </div>
        </div>

        <div class="col-md-4">
                                                    <!-- /ofertasLaborales -->
            <a href="javascript:void(0);" onclick="modal()">  
                <div class="col-8 col-md-3 col-lg-3  fondo cuadro_enlace" data-aos="flip-up">
                    <div class="col-12 text-right col-md-12">
                        <img class="iconosPlaforma" src="<?= media(); ?>/archivos/home/ofertas_laborales.png" alt="">
                    </div>
                    <div class="col-12 text-left col-md-12">
                        <h5 class="">OFERTAS LABORALES</h5>
                    </div>
                </div>
            </a>
            <br>
            <a href="<?= base_url(); ?>/encuestaempresas" target="_blank">
                <div class="col-8 col-md-3 col-lg-3  fondo cuadro_enlace" data-aos="flip-up">
                    <div class="text-right">
                        <img class="iconosPlaforma" src="<?= media(); ?>/archivos/home/encuesta_empleadores.png" alt="">
                    </div>
                    <div class="col-md-12 text-left cuadro_texto">
                        <h5 class="">ENCUESTA <br>EMPLEADORES</h5> 
                    </div>
                </div>
            </a>
        </div>

    </div>

</div>


<br><br><br><br>
<!-- SEGUNDAS ESPECIALIDADES -->
<div class="modal fade" id="modalInformacionSesion" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-body">

                <form id="formUsuario" name="formUsuario" class="form-horizontal text-center">

                    <div class="form-group  col-md-12">
                        <img style="max-width: 250px;" src="<?= media(); ?>/archivos/logos/logoUse.png" alt="">
                    </div>

                    <div class="form-group col-md-12 ">
                        <a href="javascript:void(0);" onclick="modalNuevoUsuario()" class="btn btn-outline-primary pl-5 pr-5">
                            Nuevo usuario
                        </a>
                    </div>

                    <div class="form-group col-md-12 ">
                        <a href="javascript:void(0);" onclick="modalUsuariosRegistrados()" class="btn btn-outline-primary pl-5 pr-5">
                            Ya estoy registrado
                        </a>
                    </div>

                    <!-- <div class="form-group col-md-12 ">
                        <a href="<?= base_url(); ?>/solicitudempleo" class="btn btn-outline-primary pl-5 pr-5">
                            Acceso a empresa
                        </a>
                    </div> -->

                </form>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="modalBolsasWork" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-body">

                <form id="formUsuario" name="formUsuario" class="form-horizontal text-center">
                    <div>
                        <h4>Dar clic para acceder a las bolsas de trabajo</h4>
                    </div>

                    <br>
                    <a target="_blank"  href="https://jobboard.universia.net/unitruoportunidades">
                        <div class="form-group  col-md-12">
                            <img style="max-width: 150px;" src="<?= media(); ?>/archivos/bolsa_de_trabajo/bolsa_unt.png" alt="">
                        </div>
                    </a>

                    <a target="_blank"  href="https://www.empleosperu.gob.pe/portal-mtpe/">
                        <div class="form-group col-md-12 ">
                            <img style="max-width: 250px;" src="<?= media(); ?>/archivos/bolsa_de_trabajo/mtp_unt.png" alt="">
                        </div>
                    </a>

                    <a target="_blank"  href="https://www.abriljobs.com/jobs?page=1">
                        <div class="form-group col-md-12 ">
                            <img style="max-width: 150px;" src="<?= media(); ?>/archivos/bolsa_de_trabajo/abril_ats.png" alt="">
                        </div>
                    </a>


                </form>
            </div>

        </div>
    </div>
</div>
<!-- registro de usuarios -->
<div class="modal fade" id="modalRegistro" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-body">

                <form id="formUsuario" name="formUsuario" class="form-horizontal">

                    <div class="form-group  col-md-12  text-center">
                        <img style="max-width: 250px;" src="<?= media(); ?>/archivos/logos/logoUse.png" alt="">
                    </div>

                    <div class="form-group col-md-12">
                        <label for="dni">Dni</label>
                        <input type="text" class="form-control  " id="dni" name="dni" required="">
                    </div>

                    <div class="form-group col-md-12">
                        <label for="nombre">Nombres y Apellidos</label>
                        <input type="text" class="form-control  " id="nombre" name="nombre" required="">
                    </div>

                    <div class="form-group col-md-12">
                        <label for="escuela">Escuela</label>
                        <input type="text" class="form-control  " id="escuela" name="escuela" required="">
                    </div>

                    <div class="form-group col-md-12">
                        <label for="celular">Celular</label>
                        <input type="text" class="form-control  " id="celular" name="celular" required="">
                    </div>

                    <div class="form-group col-md-12">
                        <label for="email">Email</label>
                        <input type="text" class="form-control  " id="email" name="email" required="">
                    </div>

                    <a href="javascript:void(0);" onclick="registroUsuario()" class="btn btn-outline-primary pl-5 pr-5">
                            Ingresar
                        </a>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- usuarios registrados -->

<div class="modal fade" id="modalUsuariosRegistrados" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-body">

                <form id="formUsuario" name="formUsuario" class="form-horizontal" onsubmit="return false;">

                    <div class="form-group  col-md-12 text-center">
                        <img style="max-width: 250px;" src="<?= media(); ?>/archivos/logos/logoUse.png" alt="">
                    </div>

                    <div class="form-group col-md-12">
                        <label for="dni_usuario">Dni</label>
                        <input type="text" class="form-control  " id="dni_usuario" name="dni_usuario" required="">
                    </div>

                    <div id="usuarioInfo">

                    </div>



                 
                    
                    <a href="javascript:void(0);" onclick="buscarUsuario()" class="btn btn-outline-primary pl-5 pr-5">
                            Acceder
                        </a>
                </form>
            </div>

        </div>
    </div>
</div>


<?php footer($data); ?>

<script>
    function ofertasLaborales() {


        setTimeout(function() {
        $('#modalBolsasWork').modal('show'); // Reemplaza con el ID del modal que quieres mostrar
        }, 1350);

        // Recargar la página al cerrar el modal
        $('#modalBolsasWork').on('hidden.bs.modal', function () {
        location.reload();
        });

        //$('#modalBolsasWork').modal('show');
        // console.log('xd');
    }

















    function empleos() {
        $.ajax({
            method: "GET",
            url: "" + base_url + "/bolsadetrabajo/get",
            //data: datax
            //data: fd,
            processData: false, // tell jQuery not to process the data
            contentType: false // tell jQuery not to set contentType

        }).done(function(response) {
            var info = JSON.parse(response);
            listado = '';

            for (i = 0; i < info.length; i++) {
                listado = listado +

                    `
                    <div class="col-12 row callout callout-danger">
                        <div class="col-4">
                            <img class="img-fluid" src="<?= media() ?>/archivos/empresa/` + info[i].imagen + `">
                        </div>
                        <div class="col-8">
                            <h5><span>` + info[i].NombrePuesto + `</span></h5>
                            <h5>Empresa: <span>` + info[i].nombreEmpresa + `</span></h5>                           
                        </div>                      
                            <div class="col-12">
                                <h5><span> ` + info[i].nombreEscuela + `</span></h5>
                            </div>
                            <div class="col-12 text-center">
                                <a href="javascript:void(0);" class="btn btn-outline-primary" onclick="ver(` + info[i].idEmpleos + ` )" >Más Información</a>
                            </div>                       
                    </div>
                   
                `;

            }

            //console.log(listado);

            $("#empleos").html(listado);

        });
    }

    function ver(id) {
        $.ajax({
            method: "GET",
            url: "" + base_url + "/bolsadetrabajo/getOne/" + id,
            //data: datax
            //data: fd,
            processData: false, // tell jQuery not to process the data
            contentType: false // tell jQuery not to set contentType

        }).done(function(response) {
            var info = JSON.parse(response);
            console.log(info);
            console.log(info[0].NombrePuesto);

            var descripcionpuesto = null;

            descripcionpuesto = '<h4>Descripcion Puesto:</h4>' + info[0].DescripcionPuesto;

            $("#nombrePuesto").html(info[0].NombrePuesto);
            $("#DescripcionPuesto").html(descripcionpuesto);


            //console.log(listado);



        });
    }

    $(document).ready(function() {
        // modal();
    });

    function modal() {
        $('#modalInformacionSesion').modal({
            backdrop: 'true',
            keyboard: false
        });
    }

    function modalNuevoUsuario() {
        $('#modalInformacionSesion').modal('hide');
        $('#modalRegistro').modal({
            backdrop: 'true',
            keyboard: false
        });
    }

    function modalUsuariosRegistrados() {
        $('#modalInformacionSesion').modal('hide');
        $('#modalUsuariosRegistrados').modal({
            backdrop: 'true',
            keyboard: false
        });
    }

    function registroUsuario() {
        $('#modalInformacionSesion').modal('hide');
        $('#modalRegistro').modal({
            backdrop: 'static',
            keyboard: false
        });

        var dni = $("#dni").val();
        var nombre = $("#nombre").val();
        var escuela = $("#escuela").val();
        var celular = $("#celular").val();
        var email = $("#email").val();

        if (dni == 0) {
            swal("Atención!", "Debe ingresar el número de DNI", "warning");
            return;
        }

        if (nombre == 0) {
            swal("Atención!", "Debe ingresar el nombre", "warning");
            return;
        }

        if (escuela == 0) {
            swal("Atención!", "Debe ingresar la escuela", "warning");
            return;
        }

        if (celular == 0) {
            swal("Atención!", "Debe ingresar el numero de celular", "warning");
            return;
        }

        if (email == 0) {
            swal("Atención!", "Debe ingresar el email", "warning");
            return;
        }

        var fd = new FormData();
        fd.append("dni", dni);
        fd.append("nombre", nombre);
        fd.append("escuela", escuela);
        fd.append("celular", celular);
        fd.append("email", email);

        divLoading.style.display = "flex";

        $.ajax({
            method: "POST",
            url: "" + base_url + "/Usuarios_bolsa_trabajo/set",
            //data: datax
            data: fd,
            processData: false, // tell jQuery not to process the data
            contentType: false // tell jQuery not to set contentType

        }).done(function(response) {
            //console.log(response);
            //location.reload(); //recargar
            console.log(response); // Para depuración

            try {
                var data = JSON.parse(response); // Asegurarse de parsear la respuesta JSON

                if (data.status) {
                    swal("Éxito!", data.msg, "success");
                    $('#modalRegistro').modal('hide'); // Cerrar modal si es exitoso
                    

                    setTimeout(function() {
                        location.reload();
                    }, 1600);
                    
                
                } else {
                    swal("Error!", data.msg, "error");
                }
            } catch (error) {
                console.error("Error procesando respuesta:", error);
                swal("Error!", "Hubo un problema con el registro.", "error");
            }

            divLoading.style.display = "none"; // Ocultar loading
            }).fail(function(jqXHR, textStatus, errorThrown) {
                console.error("Error AJAX:", textStatus, errorThrown);
                swal("Error!", "No se pudo conectar con el servidor.", "error");
                divLoading.style.display = "none";
    });

    }

    function buscarUsuario() {

        var dni_usuario = $("#dni_usuario").val();

        var fd = new FormData();
        fd.append("dni_usuario", dni_usuario);

        $.ajax({
            method: "POST",
            url: "" + base_url + "/usuarios_bolsa_trabajo/getone",
            //data: datax
            data: fd,
            processData: false, // tell jQuery not to process the data
            contentType: false // tell jQuery not to set contentType

        }).done(function(response) {

            var info = JSON.parse(response);

            // Validar si el usuario fue encontrado
            if (!info.data || !info.data.nombre) {
                $("#usuarioInfo").html("<p class='text-danger'>DNI no encontrado. Verifique el número e intente de nuevo.</p>");
                return;
            }

            console.log(info.data.dni);

            const nombreCompleto = info.data.nombre || "Invitado";
            const palabras = nombreCompleto.split(" "); // Divide el nombre en palabras
            const nombreCorto = palabras.slice(0, 2).join(" "); 
            
            listado =
                `
                    <div class="text-center  mb-2">
                       <h5 class="azul">Bienvenido <br>${nombreCorto}</h5>
                    </div>  <br>                        
                `;
            $("#usuarioInfo").html(listado);
            //modal('hide');
            
            setTimeout(function() {
            $('#modalUsuariosRegistrados').modal('hide');
            }, 1300);

            ofertasLaborales();


            // $('#modalBolsasWork').modal('show');


            //console.log('xd');

            console.log(info);
        });
    }

    $(document).ready(function() {
    $("#dni_usuario").keypress(function(event) {
        if (event.which === 13) { // Código 13 = tecla Enter
            event.preventDefault(); // Evita que el formulario se envíe
            buscarUsuario(); // Llama a la función que hace la búsqueda
        }
    });
});
</script>
