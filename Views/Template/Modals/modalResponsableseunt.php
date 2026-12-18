<!-- Modal -->
<div class="modal fade" id="modalFormResponsable" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" >
    <div class="modal-content">
      <div class="modal-header headerRegister">
        <h5 class="modal-title" id="titleModal">Nuevo responsable</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form id="formResponsableseunt" name="formResponsableseunt" class="form-horizontal">
              <input type="hidden" id="idResponsableseunt" name="idResponsableseunt" value="">
              <p class="text-primary">Todos los campos son obligatorios.</p>

          
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="txtNombre">DNI</label>
                  <input type="number" min="0" class="form-control valid validText" id="txtDni" name="txtDni" required="">
                </div>
                <div class="form-group col-md-6">
                  <label for="txtApellido">Nombres</label>
                  <input type="text" class="form-control valid validText" id="txtNombres" name="txtNombres" required="">
                </div>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="txtTelefono">Contraseña</label>
                  <input type="password" class="form-control" id="txtPassword" name="txtPassword" >
                </div>
                <div class="form-group col-md-6">
                  <label for="txtEmail">Escuela</label>
                  <input type="email" class="form-control valid validText" id="txtEscuela" name="txtEscuela" required="">
                </div>
              </div>
             <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="listStatus">Status</label>
                    <select class="form-control selectpicker" id="listStatus" name="listStatus" required >
                        <option value="1">Activo</option>
                        <option value="2">Inactivo</option>
                    </select>
                </div>
             </div>

              <div class="tile-footer">
                <button id="btnActionForm" class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i><span id="btnText">Guardar</span></button>&nbsp;&nbsp;&nbsp;
                <button class="btn btn-danger" type="button" data-dismiss="modal"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cerrar</button>
              </div>
            </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalViewResponsable" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" >
    <div class="modal-content">
      <div class="modal-header header-primary">
        <h5 class="modal-title" id="titleModal">Datos del responsable</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered">
          <tbody>
  
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

