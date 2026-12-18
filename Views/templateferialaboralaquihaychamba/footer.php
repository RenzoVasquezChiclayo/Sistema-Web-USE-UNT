
<link rel="stylesheet" href="<?= media(); ?>/aos/aos.css">
<div class="col-12">
<footer class="row p-2" style="background-color: #12377b;">
    <div class="col-6 col-md-6 col-lg-6 col-xl-3 text-light text-center" style="margin: auto;" data-aos="fade-down-left">
        <img src="<?= media(); ?>/archivos/logos/logoUseBlanco.png" style="width: 80%; ">
    </div>
    <div class="col-6 col-md-6 col-lg-6 col-xl-3 text-light " style="margin: auto auto;" data-aos="fade-down">
        <h5>Unidad de Seguimiento del Egresado</h5>
        <br>
        <h5>use@unitru.edu.pe</h5>
        <br>
        <div class="col-12 ">
            <a target="_blank" href="https://www.facebook.com/use.unt">
                <img src="<?= media(); ?>/archivos/logos/fbwite.png" style="width:10%">
            </a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a target="_blank" href="https://instagram.com/use.unt?igshid=YmMyMTA2M2Y=">
                <img src="<?= media(); ?>/archivos/logos/instawite.png" style="width:10%">
            </a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a target="_blank" href="https://www.youtube.com/channel/UCXyJxRPtWA72esjZKAQdeOw">
                <img src="<?= media(); ?>/archivos/logos/youtwite.png" style="width:10%">
            </a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a target="_blank" href="https://www.linkedin.com/in/unidad-de-seguimiento-del-egresado-unt-0b53aa23b/">
                <img src="<?= media(); ?>/archivos/logos/inwite.png" style="width:10%">
            </a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a target="_blank" href="https://www.tiktok.com/@use.unt">
                <img src="<?= media(); ?>/archivos/logos/tkicon.png" style="width:10%">
            </a>
        </div>
        <br>
        <div class="col-12">
            <div class="col-6 m-auto">
                <a href="<?= base_url(); ?>/libroreclamaciones">
                    <img class="img-fluid" src="<?= media(); ?>/img/libro-reclamaciones.png" alt="">
                </a>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-12 col-lg-12 col-xl-6 text-light" style="margin: auto auto;" data-aos="fade-down-right">
        <!-- <form class="formulario" action="enviar-prueba.php" method="POST"> -->
        <form id="frmempleo" class="col-12 d-flex flex-column" name="frmempleo" method="post" submit="return false">
            <input type="hidden" name="accion" id="accion" value="REGISTRAR_EMPLEO">
            <div class="row" style="width: 100%;" data-aos="fade-down-left">
                <div class="col-md-8">
                    <div class="d-flex flex-column">
                        <p>Envíanos un mensaje</p>
                        <input type="text" id="email" class="input p-3" placeholder="Ingresar el correo Electrónico" required>
                        <br>
                        <textarea name="" id="mensaje" class="input p-3" rows="4" placeholder="Ingresar el Mensaje"></textarea>
                    </div>
                </div>
                <div class="col-md-2 text-center">
                    <br><br>
                    <input type="text" id="contacto" class="input p-3" placeholder="Número de Contacto" required>
                    <br><br>
                    <button type="button" class="input bg-warning enviar pt-2 pb-2 pl-5 pr-5 text-white" onclick="crearTicket()">
                        <h4>ENVIAR</h4>
                    </button>
  
                </div>

            </div>
        </form>
    </div>

</footer>
</div>


<!-- SEGUNDAS ESPECIALIDADES -->
<div class="modal fade" id="modalPerfiles" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-center" id="correoweb">


                </div>
            </div>
        </div>
    </div>
</div>
<script>
    window.addEventListener("scroll", function () {
        var header = document.querySelector("header");

        if (window.scrollY > 0) {
            header.classList.add('down');
        } else {
            header.classList.remove('down');
        }
    });
</script>
<script type="text/javascript" src="<?= media(); ?>/jsinicio/menu.js"></script>
<script type="text/javascript" src="<?= media(); ?>/aos/aos.js"></script>
<!-- <script type="text/javascript" src="<?= media(); ?>/jsinicio/menu.js"></script> -->
<script type="text/javascript" src="<?= media(); ?>/jsinicio/aos.js"></script>
<script type="text/javascript" src="<?= media(); ?>/jsinicio/Swiper8.0.6.js"></script>


<script type="text/javascript" src="<?= media(); ?>/jsinicio/funciones.js"></script>
<script type="text/javascript" src="<?= media(); ?>/jsinicio/enlacesScroll.js"></script>
<script type="text/javascript" src="<?= media(); ?>/jsinicio/main.js"></script>
<script type="text/javascript" src="<?= media(); ?>/jsinicio/jquery3.1.0.min.js"></script>

<script src="<?= media(); ?>/js/bootstrap.min.js"></script>
