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
                        

                        <td>
                        <?php if (!empty($item['workHours'])) : ?>
                        <?php echo htmlspecialchars($item['workHours']); ?> <!-- Nuevo dato -->
                        <?php else : ?>
                          <span><strong>No especificado</strong></span>
                          <?php endif; ?>
                        </td>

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
