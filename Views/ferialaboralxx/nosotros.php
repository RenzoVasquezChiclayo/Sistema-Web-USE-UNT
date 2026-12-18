<?php headferialaboralxx($data); ?>
<?php obj($data); ?>

<div class="row m-auto">
  <img class="img-fluid" style="width: 100%; display: block;" src="<?= media(); ?>/archivos/ferialaboralxx/logos_empresa/port_nosotros.png"  />
</div>

<section class="equipo text-center">
  <div class="container" data-aos="fade-down">
    <h1 class="titulo-equipo" >CONOCE NUESTRO EQUIPO</h1>

    <!-- Fila 1 -->

    <div class="row justify-content-center align-items-center mb-5">
      <div class="col-md-3 equipo-miembro">
        <img src="<?= media(); ?>/archivos/ferialaboralxx/nosotros/sosa_marco.png" class="img-fluid" alt="Eduardo Sosa">
        <h5 class="mt-2">EDUARDO SOSA ANCAJIMA</h5>
        <p style="white-space: nowrap; margin-left: -20px;">DIR. UNIDAD DE SEGUIMIENTO DEL EGRESADO</p>
      </div>
      <div class="col-md-1 d-none d-md-block">
        <div class="linea-horizontal"></div>
      </div>
      <div class="col-md-3 equipo-miembro">
        <img src="<?= media(); ?>/archivos/ferialaboralxx/nosotros/katy_marco.png" class="img-fluid" alt="Katherine Nureña">
        <h5 class="mt-2" style="white-space: nowrap;">KATHERINE NUREÑA RODRÍGUEZ</h5>
        <p>INGENIERA ESTADÍSTICO</p>
      </div>
      <div class="col-md-1 d-none d-md-block">
        <div class="linea-horizontal"></div>
      </div>
      <div class="col-md-3 equipo-miembro">
        <img src="<?= media(); ?>/archivos/ferialaboralxx/nosotros/andy_marco.png" class="img-fluid" alt="Andy Benites">
        <h5 class="mt-2">ANDY BENITES ZAVALETA</h5>
        <p>COMUNICADOR/DISEÑADOR</p>
      </div>
    </div>

    <!-- Fila 2 -->
    <div class="row justify-content-center align-items-center">
      <div class="col-md-3 equipo-miembro">
        <img src="<?= media(); ?>/archivos/ferialaboralxx/nosotros/gerson_marco.png" class="img-fluid" alt="Gerson Huerta">
        <h5 class="mt-2">GERSON HUERTA HERRERA</h5>
        <p style="white-space: nowrap; margin-left: -12px">CIENCIAS POLÍTICAS Y GOBERNABILIDAD</p>
      </div>
      <div class="col-md-1 d-none d-md-block">
        <div class="linea-horizontal"></div>
      </div>
      <div class="col-md-3 equipo-miembro">
        <img src="<?= media(); ?>/archivos/ferialaboralxx/nosotros/kevin_marco.png" class="img-fluid" alt="Kevin Ramos">
        <h5 class="mt-2">KEVIN RAMOS AGUILAR</h5>
        <p>LICENCIADO EN PSICOLOGÍA</p>
      </div>
      <div class="col-md-1 d-none d-md-block">
        <div class="linea-horizontal"></div>
      </div>
      <div class="col-md-3 equipo-miembro">
        <img src="<?= media(); ?>/archivos/ferialaboralxx/nosotros/german_marco.png" class="img-fluid" alt="German Ayala">
        <h5 class="mt-2">GERMAN AYALA JILAPA</h5>
        <p>INGENIERO DE SISTEMAS</p>
      </div>
    </div>
  </div>
</section>

<style>
  .titulo-equipo {
  font-size: 32px;
  font-weight: 700;
  color: #1c2c5b; /* azul institucional o reemplaza con tu color */
  margin: 30px 0px;
  text-transform: uppercase;
}
/* nuestro equipo */
.equipo-miembro img {
  max-height: 240px;
  object-fit: contain;
}
.equipo{
  margin-bottom: 30px;
}
/* .linea-horizontal {
  height: 5px;
  background-color: #1c2c5b;
  width: 100%;
  margin-top: 60px;
} */
</style>

<?php footerferialaboralxx($data); ?>