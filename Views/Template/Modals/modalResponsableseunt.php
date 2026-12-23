<!-- Modal -->
<div class="modal fade" id="modalFormResponsable" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header headerRegister">
        <h5 class="modal-title" id="titleModal">Nuevo responsable</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="formResponsableseunt" name="formResponsableseunt" class="form-horizontal">
          <input type="hidden" id="idResponsable" name="idResponsable" value="">
          <input type="hidden" id="tipoOperacion" name="tipoOperacion" value="NUEVO">

          <p class="text-primary">
            Todos los campos son obligatorios al registrar un responsable.
          </p>

          <div class="form-row">

            <div class="form-group col-md-4">
              <label for="txtDni">DNI</label>
              <input type="text"
                class="form-control valid validNumber"
                id="txtDni"
                name="txtDni"
                maxlength="8"
                minlength="8"
                required
                onkeypress="return controlTag(event);">
            </div>

            <div class="form-group col-md-8">
              <label for="txtNombres">Nombres y apellidos</label>
              <input type="text"
                class="form-control valid validText"
                id="txtNombres"
                name="txtNombres"
                maxlength="150"
                required>
            </div>

          </div>

          <div class="form-row">

            <div class="form-group col-md-6">
              <label for="listEscuela">Escuela Profesional</label>
              <select class="form-control"
                id="listEscuela"
                name="listEscuela"
                required>
                <option value="">Seleccione una escuela</option>
              </select>
            </div>

            <div class="form-group col-md-6">
              <label for="txtPassword">Contraseña</label>
              <input type="password"
                class="form-control"
                id="txtPassword"
                name="txtPassword"
                minlength="6"
                autocomplete="new-password">
              <small class="text-muted" id="passwordHelp">
                Ingrese la contraseña inicial del responsable.
              </small>
            </div>

          </div>

          <div class="form-group">
            <div class="alert alert-info">
              <i class="fas fa-info-circle"></i>
              Al asignar un nuevo responsable a una escuela,
              la asignación anterior finalizará automáticamente.
            </div>
          </div>

          <div class="tile-footer">
            <button id="btnActionForm"
              class="btn btn-primary"
              type="submit">
              <i class="fa fa-fw fa-lg fa-check-circle"></i>
              <span id="btnText">Guardar</span>
            </button>

            &nbsp;&nbsp;&nbsp;

            <button class="btn btn-danger"
              type="button"
              data-dismiss="modal">
              <i class="fa fa-fw fa-lg fa-times-circle"></i>
              Cerrar
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal historial del responsable -->
<div class="modal fade" id="modalViewResponsable" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header header-primary">
                <h5 class="modal-title">
                    <i class="fas fa-history"></i>
                    Historial del responsable
                </h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Acción</th>
                            <th>Descripción</th>
                            <th>Fecha de acción</th>
                        </tr>
                    </thead>

                    <tbody id="containerViewResponsable">
                    </tbody>
                </table>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Cerrar
                </button>
            </div>

        </div>
    </div>
</div>