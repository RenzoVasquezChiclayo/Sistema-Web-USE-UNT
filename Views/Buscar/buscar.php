<?php
headerAdmin($data);
//getModal('modalBusqueda', $data);
?>

<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fas fa-search"></i> <?= $data['page_title'] ?>
        <?php if ($_SESSION['permisos'][37]['w']) { ?>
        <?php } ?>
      </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?= base_url(); ?>/dashboard">Búsqueda de Empleos</a></li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="tile">
        <div class="tile-body">
             <!-- Campo de búsqueda -->
            <div class="input-group mb-3">
                <input type="text" class="form-control" id="searchBox" placeholder="Buscar empleo...">
                <button class="btn btn-primary" id="searchButton">Buscar</button>
            </div>
            <!-- ------------------- -->
             <!-- Nuevo campo de búsqueda por industria -->
          <div class="input-group mb-3">
              <select id="industrySelect" class="form-control">
                  <option value="">Seleccione un sector</option>
                  <option value="ADMINISTRATIVE">Actividades administrativas</option>
                  <option value="OCCUPATIONS">Actividades relacionadas con profesiones, artes y oficios</option>
                  <option value="PUBLIC_ADMINISTRATION">Administración pública y seguridad social</option>
                  <option value="AGRICULTURE">Agricultura, ganadería, silvicultura y pesca</option>
                  <option value="AERONAUTICAL">Aeronáutica, Aviación</option>
                  <option value="ARCHITECTURE">Arquitectura y planificación</option>
                  <option value="ARTS">Arte, entretenimiento y ocio</option>
                  <option value="AUDITING">Auditoría y contabilidad</option>
                  <option value="BANKING">Banca y servicios financieros</option>
                  <option value="CHEMICAL">Industria y producción química y farmacéutica</option>
                  <option value="CONSTRUCTION">Construcción y obras de ingeniería civil</option>
                  <option value="CUSTOMER_SERVICE">Atención al cliente</option>
                  <option value="DESIGN">Diseño y artes gráficas</option>
                  <option value="SPORTS">Deporte, fitness y recreación</option>
                  <option value="ENGINEERING">Ingenieros </option>
                  <option value="ENVIRONMENT">Energía renovable y medio ambiente</option>
                  <option value="TEACHING">Enseñanza, Docencia, Educación y Formación</option>
                  <option value="NGO">Fundaciones, asociaciones y ONGs</option>
                  <option value="FOOD">Industria y producción alimentaria</option>
                  <option value="INDUSTRY">Industria y producción (exc. Alimentación, química y farmacéutica)</option>
                  <option value="HEALTH">Sanidad, medicina, enfermería y trabajo social</option>
                  <option value="HUMAN_RESOURCES">Gestión de recursos humanos</option>
                  <option value="INSURANCE">Seguros, reaseguros y fondos de pensiones</option>
                  <option value="JOURNALISM">Periodismo y comunicación</option>
                  <option value="LEGAL">Derecho y legal</option>
                  <option value="LOGISTICS">Ingeniería del transporte, logística, cadena de suministro y almacenamiento</option>
                  <option value="MANAGEMENT">Gestión de empresas</option>
                  <option value="MARKETING">Marketing y publicidad</option>
                  <option value="REAL_STATE">Actividades inmobiliarias</option>
                  <option value="RDI">Calidad y producción </option>
                  <option value="RETAIL">Comercio al por menor, tiendas</option>
                  <option value="VEHICLES">Comercio y reparación de vehículos</option>
                  <option value="PROFESSIONAL">Actividades profesionales, científicas y técnicas</option>
                  <option value="RISKS">Riesgos</option>
                  <option value="RESTAURANTS">Hostelería y restauración</option>
                  <option value="SALES">Comercial y ventas</option>
                  <option value="SECURITY">Servicios militares y de protección</option>
                  <option value="SOCIAL_SERVICE">Servicios Sociales y comunitarios</option>
                  <option value="SOFTWARE">Informática y Telecomunicaciones</option>
                  <!-- <option value="TECHNICAL">Servicio técnico</option> -->
                  <option value="TRANSPORTATION">Transporte de mercancía</option>
                  <option value="TRAVEL">Turismo y agencias de viajes</option>
                  
              </select>
              <button class="btn btn-secondary" id="industryButton">Buscar por sector</button>
          </div>
          <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-hover table-bordered" id="datatable">
                <thead>
                    <tr>
                    <th>Logo</th> <!-- Nueva columna IMAGEN-->
                    <th>Título del Empleo</th>
                    <th>Empresa</th>
                    <!-- <th>Tipo de Contrato</th> Nuevo campo -->
                    <th>Nº vacantes</th> <!-- Nuevo campo -->
                    <th>Horas de Trabajo</th> <!-- Nuevo campo -->
                    <th>Enlace</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data['results'])) : ?>
                    <?php foreach ($data['results'] as $item) : ?>
                        <tr>
                         <!-- //070325  -->
                        <td>
                          <?php if (!empty($item['logo'])) : ?>
                          <img src="<?php echo htmlspecialchars($item['logo']); ?>" alt="Logo" style="width: 50px; height: 50px; object-fit: contain;">
                          <?php else : ?>
                          <span>Sin logo</span>
                          <?php endif; ?>
                        </td>
                          <!-- ------ -->

                        <td><?php echo htmlspecialchars($item['title']); ?></td>
                        <td><?php echo htmlspecialchars($item['company']); ?></td>
                        <td><?php echo htmlspecialchars($item['totalJobOpenings']); ?></td> <!-- Nuevo dato -->
                        

                        <td><?php echo !empty($item['workHours']) ? htmlspecialchars($item['workHours']) : '<strong>No especificado</strong>'; ?></td>

                        <td>
                            <a href="<?php echo htmlspecialchars($item['url']); ?>" target="_blank">
                            <?php echo htmlspecialchars($item['url']); ?>
                            </a>
                        </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php else : ?>
                    <tr><td colspan="5" class="text-center">No se encontraron resultados.</td></tr>
                    <?php endif; ?>
                </tbody>
                </table>
            </div>
        </div>
      </div>
    </div>
  </div>
</main>
<script>
    const base_url = "<?= base_url(); ?>";
</script>
<script src="<?= media(); ?>/js/functions_busquedaUniversia.js"></script>

<?php footerAdmin($data); ?>
