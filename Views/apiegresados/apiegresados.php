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
          <div class="input-group mb-3">
              <select id="industrySelect" class="form-control">
                  <option value="">Seleccione una escuela</option>
              </select>
              <button class="btn btn-secondary" id="escuelaButton">Buscar por escuela</button>
          </div>
          <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-hover table-bordered" id="datatable">
                <thead>
                    <tr>
                    <th>DNI</th>
                    <th>Nombres</th>
                    <th>Celular</th>
                    <th>Direccion</th>
                    <th>Escuela</th>
                    <th>N° matricula</th>
                    <th>Fecha egreso</th>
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
