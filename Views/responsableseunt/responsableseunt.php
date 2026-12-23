<?php
headerAdmin($data);
getModal('modalResponsableseunt', $data);
?>
<div id="contentAjax"></div>
<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fas fa-user-tag"></i> <?= $data['page_title'] ?>
        <?php if ($_SESSION['permisosMod']['w']) { ?>
          <button class="btn btn-primary" type="button" onclick="openModal();"><i class="fas fa-plus-circle"></i> Nuevo</button>
        <?php } ?>
      </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?= base_url(); ?>/roles"><?= $data['page_title'] ?></a></li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="tile">
        <div class="tile-body">
          <div class="table-responsive">
            <table class="table table-hover table-bordered" id="tableResponsables">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>DNI</th>
                  <th>Nombres y apellidos</th>
                  <th>Escuela Profesional</th>
                  <th>Fecha de inicio</th>
                  <th>Fecha de fin</th>
                  <th>Estado</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- MODAL PARA EXPORTAR REPORTES -->
  <div class="modal fade" id="modalExportarResponsables" tabindex="-1" role="dialog"
    aria-labelledby="titleModalExportar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="titleModalExportar">
            <i class="fas fa-file-export"></i> Exportar reporte de responsables
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">

          <div class="form-group">
            <label>Tipo de reporte</label>

            <div class="custom-control custom-radio mb-2">
              <input type="radio" id="reporteGeneral"
                name="tipoReporteExportacion"
                class="custom-control-input" value="general" checked>
              <label class="custom-control-label" for="reporteGeneral">
                <strong>Reporte general</strong>
                <br>
                <small class="text-muted">
                  Todos los responsables y su última asignación.
                </small>
              </label>
            </div>

            <div class="custom-control custom-radio">
              <input type="radio" id="reporteEscuela"
                name="tipoReporteExportacion"
                class="custom-control-input" value="escuela">
              <label class="custom-control-label" for="reporteEscuela">
                <strong>Reporte por escuela profesional</strong>
                <br>
                <small class="text-muted">
                  Historial completo de responsables de una escuela.
                </small>
              </label>
            </div>
          </div>

          <div class="form-group" id="containerEscuelaExportacion" style="display:none;">
            <label for="listEscuelaExportacion">Escuela profesional</label>
            <select class="form-control" id="listEscuelaExportacion">
              <option value="">Seleccione una escuela</option>
            </select>
          </div>

          <div class="alert alert-info mb-0">
            <i class="fas fa-info-circle"></i>
            Seleccione el tipo de reporte que desea generar.
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">
            Cancelar
          </button>

          <button type="button" class="btn btn-primary"
            id="btnGenerarReporte">
            <i class="fas fa-download"></i> Generar reporte
          </button>
        </div>

      </div>
    </div>
  </div>

  <!-- TABLA OCULTA UTILIZADA PARA GENERAR LOS ARCHIVOS -->
  <div style="display:none;">
    <table id="tableExportacion">
      <thead>
        <tr>
          <th>ID</th>
          <th>DNI</th>
          <th>Nombres y apellidos</th>
          <th>Escuela profesional</th>
          <th>Fecha de inicio</th>
          <th>Fecha de fin</th>
          <th>Estado</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</main>
<?php footerAdmin($data); ?>