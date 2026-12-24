<?php
headerAdmin($data);
//getModal('modalBusqueda', $data);
?>

<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fas fa-search"></i> <?= $data['page_title'] ?>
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
          <div class="row mb-3">

            <div class="col-md-3 mb-2">
              <input
                type="text"
                class="form-control"
                id="searchBox"
                placeholder="Año de egreso (Ej. 2023)"
                maxlength="4"
                minlength="4"
                inputmode="numeric"
                pattern="[0-9]{4}"
                autocomplete="off">
            </div>

            <div class="col-md-6 mb-2">
              <select id="escuelaSelect" class="form-control">
                <option value="">Seleccione una escuela</option>

                <?php if (!empty($data['escuelas'])) : ?>
                  <?php foreach ($data['escuelas'] as $escuela) : ?>
                    <option value="<?= htmlspecialchars($escuela['id_api'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                      <?= htmlspecialchars($escuela['nombreEscuela'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                  <?php endforeach; ?>
                <?php endif; ?>

              </select>
            </div>

            <div class="col-md-3 mb-2">
              <button
                class="btn btn-secondary btn-block"
                id="escuelaButton"
                type="button">
                <i class="fa fa-search"></i> Consultar egresados
              </button>
            </div>

          </div>
          <div class="col-md-12">
            <div class="table-responsive">
              <div class="table-responsive">
                <table class="table table-hover table-bordered" id="datatable">
                  <table class="table table-hover table-bordered" id="datatable">
                    <thead>
                      <tr>
                        <th>DNI</th>
                        <th>Nombres</th>
                        <th>Celular</th>
                        <th>Dirección</th>
                        <th>Escuela</th>
                        <th>N° Matrícula</th>
                        <th>Fecha egreso</th>
                        <th>Correo institucional</th>
                      </tr>
                    </thead>

                    <tbody>
                      <tr>
                        <td colspan="8" class="text-center">
                          Realice una búsqueda para mostrar resultados.
                        </td>
                      </tr>
                    </tbody>
                  </table>
                  <tbody>
                    <?php if (!empty($data['results'])) : ?>
                      <?php foreach ($data['results'] as $item) : ?>
                        <tr>
                          <td><?= htmlspecialchars($item['dni'] ?? '') ?></td>
                          <td><?= htmlspecialchars($item['nombres'] ?? '') ?></td>
                          <td><?= htmlspecialchars($item['direccion'] ?? '') ?></td>
                          <td><?= htmlspecialchars($item['escuela'] ?? '') ?></td>
                          <td><?= htmlspecialchars($item['matricula'] ?? '') ?></td>
                          <td><?= htmlspecialchars($item['fecha_egreso'] ?? '') ?></td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else : ?>
                      <tr>
                        <td colspan="6" class="text-center">
                          No se encontraron resultados.
                        </td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</main>
<script>
  const base_url = "<?= base_url(); ?>";
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- JavaScript del módulo -->
<script src="<?= media(); ?>/js/functions_apiEgresado.js"></script>

<?php footerAdmin($data); ?>