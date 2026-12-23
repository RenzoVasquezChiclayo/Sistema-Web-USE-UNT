let tableResponsables;
let rowTable = "";
let divLoading = document.querySelector("#divLoading");

document.addEventListener(
  "DOMContentLoaded",
  function () {
    // ==========================================
    // LISTAR RESPONSABLES
    // ==========================================

    tableResponsables = $("#tableResponsables").dataTable({
      aProcessing: true,
      aServerSide: true,
      ajax: {
        url: base_url + "/responsableseunt/getResponsables",
        dataSrc: "",
      },
      columns: [
        { data: "idResponsable" },
        { data: "dni" },
        { data: "nombres" },
        { data: "nombreEscuela" },
        { data: "fechaInicio" },
        { data: "fechaFin" },
        { data: "estadoTexto" },
        { data: "acciones" },
      ],
      dom: "lBfrtip",
      buttons: [
        {
          extend: "copyHtml5",
          text: "<i class='far fa-copy'></i> Copiar",
          titleAttr: "Copiar",
          className: "btn btn-secondary",
        },
        {
          extend: "excelHtml5",
          text: "<i class='fas fa-file-excel'></i> Excel",
          titleAttr: "Exportar a Excel",
          className: "btn btn-success",
        },
        {
          extend: "pdfHtml5",
          text: "<i class='fas fa-file-pdf'></i> PDF",
          titleAttr: "Exportar a PDF",
          className: "btn btn-danger",
        },
        {
          extend: "csvHtml5",
          text: "<i class='fas fa-file-csv'></i> CSV",
          titleAttr: "Exportar a CSV",
          className: "btn btn-info",
        },
      ],
      responsive: true,
      bDestroy: true,
      iDisplayLength: 10,
      order: [[0, "desc"]],
    });
    fntSelectEscuelas();
    // ==========================================
    // REGISTRAR / EDITAR RESPONSABLE
    // ==========================================

    if (document.querySelector("#formResponsableseunt")) {
      let formResponsable = document.querySelector("#formResponsableseunt");

      formResponsable.onsubmit = function (e) {
        e.preventDefault();

        let strDni = document.querySelector("#txtDni").value.trim();
        let strNombres = document.querySelector("#txtNombres").value.trim();
        let intEscuela = document.querySelector("#listEscuela").value;
        let strPassword = document.querySelector("#txtPassword").value;
        let intIdResponsable = document.querySelector("#idResponsable").value;

        if (strDni === "" || strNombres === "" || intEscuela === "") {
          swal("Atención", "Complete los campos obligatorios.", "error");
          return false;
        }

        let tipoOperacion = document.querySelector("#tipoOperacion").value;

        if (
          (tipoOperacion === "NUEVO" || tipoOperacion === "REASIGNAR") &&
          intEscuela === ""
        ) {
          swal("Atención", "Seleccione una escuela profesional.", "error");
          return false;
        }

        if (!/^[0-9]{8}$/.test(strDni)) {
          swal(
            "Atención",
            "El DNI debe contener exactamente 8 dígitos.",
            "error"
          );
          return false;
        }

        // La contraseña es obligatoria al registrar.
        if (intIdResponsable == "0" && strPassword.trim() === "") {
          swal("Atención", "Debe ingresar una contraseña.", "error");
          return false;
        }

        if (strPassword.trim() !== "" && strPassword.length < 6) {
          swal(
            "Atención",
            "La contraseña debe tener al menos 6 caracteres.",
            "error"
          );
          return false;
        }

        let elementsValid = document.getElementsByClassName("valid");

        for (let i = 0; i < elementsValid.length; i++) {
          if (elementsValid[i].classList.contains("is-invalid")) {
            swal(
              "Atención",
              "Por favor verifique los campos en rojo.",
              "error"
            );
            return false;
          }
        }

        divLoading.style.display = "flex";

        let request = window.XMLHttpRequest
          ? new XMLHttpRequest()
          : new ActiveXObject("Microsoft.XMLHTTP");

        let ajaxUrl = base_url + "/responsableseunt/setResponsable";
        let formData = new FormData(formResponsable);

        request.open("POST", ajaxUrl, true);
        request.send(formData);

        request.onreadystatechange = function () {
          if (request.readyState !== 4) return;

          divLoading.style.display = "none";

          if (request.status === 200) {
            let objData;

            try {
              objData = JSON.parse(request.responseText);
            } catch (error) {
              console.error(request.responseText);
              swal(
                "Error",
                "El servidor devolvió una respuesta inválida.",
                "error"
              );
              return;
            }

            if (objData.status) {
              tableResponsables.api().ajax.reload();

              $("#modalFormResponsable").modal("hide");
              formResponsable.reset();

              rowTable = "";

              swal("Responsables SEUNT", objData.msg, "success");
            } else {
              swal("Error", objData.msg, "error");
            }
          } else {
            swal("Error", "No se pudo procesar la solicitud.", "error");
          }
        };
      };
    }
  },
  false
);

// ==========================================
// REASIGNAR RESPONSABLE
// ==========================================

function fntReasignarResponsable(idResponsable) {
  let request = window.XMLHttpRequest
    ? new XMLHttpRequest()
    : new ActiveXObject("Microsoft.XMLHTTP");

  let ajaxUrl = base_url + "/responsableseunt/getResponsable/" + idResponsable;

  request.open("GET", ajaxUrl, true);
  request.send();

  request.onreadystatechange = function () {
    if (request.readyState !== 4) return;

    if (request.status === 200) {
      try {
        let objData = JSON.parse(request.responseText);
        document.querySelector("#tipoOperacion").value = "REASIGNAR";

        if (objData.status) {
          let responsable = objData.data;

          document.querySelector("#idResponsable").value =
            responsable.idResponsable;

          document.querySelector("#txtDni").value = responsable.dni;

          document.querySelector("#txtNombres").value = responsable.nombres;

          document.querySelector("#listEscuela").value =
            responsable.idEscuela || "";

          document.querySelector("#txtPassword").value = "";
          document.querySelector("#txtPassword").required = false;

          document.querySelector("#passwordHelp").innerHTML =
            "Se conservará la contraseña actual del responsable.";

          document.querySelector("#titleModal").innerHTML =
            "Reasignar Responsable";

          document.querySelector("#btnText").innerHTML = "Reasignar";

          $("#modalFormResponsable").modal("show");
        } else {
          swal("Error", objData.msg, "error");
        }
      } catch (error) {
        console.error(error);
        console.error(request.responseText);

        swal("Error", "Respuesta inválida del servidor.", "error");
      }
    } else {
      console.error("HTTP:", request.status);
      console.error("URL:", ajaxUrl);

      swal(
        "Error",
        "No se pudo obtener la información del responsable.",
        "error"
      );
    }
  };
}
// ==========================================
// ABRIR MODAL PARA NUEVO RESPONSABLE
// ==========================================

function openModal() {
  rowTable = "";

  document.querySelector("#tipoOperacion").value = "NUEVO";

  document.querySelector("#formResponsableseunt").reset();
  document.querySelector("#idResponsable").value = "0";

  document.querySelector("#titleModal").innerHTML = "Nuevo Responsable SEUNT";
  document.querySelector("#btnText").innerHTML = "Guardar";

  document.querySelector("#listEscuela").disabled = false;

  document.querySelector("#txtPassword").required = true;
  document.querySelector("#passwordHelp").innerHTML =
    "Ingrese la contraseña inicial del responsable.";

  $("#modalFormResponsable").modal("show");
}

// ==========================================
// CARGAR DATOS PARA EDITAR
// ==========================================

function fntEditResponsable(idResponsable) {
  let request = window.XMLHttpRequest
    ? new XMLHttpRequest()
    : new ActiveXObject("Microsoft.XMLHTTP");

  let ajaxUrl = base_url + "/responsableseunt/getResponsable/" + idResponsable;

  request.open("GET", ajaxUrl, true);
  request.send();

  request.onreadystatechange = function () {
    if (request.readyState !== 4) return;

    if (request.status === 200) {
      try {
        let objData = JSON.parse(request.responseText);
        document.querySelector("#tipoOperacion").value = "EDITAR";

        if (objData.status) {
          let responsable = objData.data;

          document.querySelector("#idResponsable").value =
            responsable.idResponsable;

          document.querySelector("#txtDni").value = responsable.dni;

          document.querySelector("#txtNombres").value = responsable.nombres;

          let selectEscuela = document.querySelector("#listEscuela");

          selectEscuela.value = responsable.idEscuela || "";

          document.querySelector("#txtPassword").value = "";

          document.querySelector("#titleModal").innerHTML =
            "Actualizar Responsable";

          document.querySelector("#btnText").innerHTML = "Actualizar";

          document.querySelector("#txtPassword").required = false;

          // Bloquear escuela si tiene asignación activa.
          if (responsable.asignacionActiva) {
            selectEscuela.disabled = true;

            document.querySelector("#passwordHelp").innerHTML =
              "El responsable tiene una asignación activa. No es posible cambiar su escuela. Primero debe finalizar su asignación actual.";
          } else {
            selectEscuela.disabled = false;

            document.querySelector("#passwordHelp").innerHTML =
              "El responsable no tiene una asignación activa. Puede ser asignado a una escuela nuevamente.";
          }

          $("#modalFormResponsable").modal("show");
        } else {
          swal("Error", objData.msg, "error");
        }
      } catch (error) {
        console.error("Error al procesar JSON:", error);
        console.error(request.responseText);

        swal(
          "Error",
          "No se pudo procesar la información del responsable.",
          "error"
        );
      }
    } else {
      swal(
        "Error",
        "No se pudo consultar la información del responsable.",
        "error"
      );
    }
  };
}

// ==========================================
// FINALIZAR RESPONSABLE
// ==========================================

function fntDelResponsable(idResponsable) {
  swal(
    {
      title: "Finalizar responsable",
      text: "¿Está seguro de finalizar la asignación de este responsable?",
      type: "warning",
      showCancelButton: true,
      confirmButtonText: "Sí, finalizar",
      cancelButtonText: "Cancelar",
      closeOnConfirm: false,
    },
    function (isConfirm) {
      if (isConfirm) {
        let request = window.XMLHttpRequest
          ? new XMLHttpRequest()
          : new ActiveXObject("Microsoft.XMLHTTP");

        let ajaxUrl = base_url + "/responsableseunt/delResponsable";

        let formData = new FormData();
        formData.append("idResponsable", idResponsable);

        request.open("POST", ajaxUrl, true);
        request.send(formData);

        request.onreadystatechange = function () {
          if (request.readyState !== 4) return;

          if (request.status === 200) {
            let objData = JSON.parse(request.responseText);

            if (objData.status) {
              swal("Responsables SEUNT", objData.msg, "success");
              tableResponsables.api().ajax.reload();
            } else {
              swal("Error", objData.msg, "error");
            }
          }
        };
      }
    }
  );
}

// ==========================================
// VER HISTORIAL DEL RESPONSABLE
// ==========================================

function fntViewResponsable(idResponsable) {
  let request = window.XMLHttpRequest
    ? new XMLHttpRequest()
    : new ActiveXObject("Microsoft.XMLHTTP");

  let ajaxUrl = base_url + "/responsableseunt/getHistorial/" + idResponsable;

  request.open("GET", ajaxUrl, true);
  request.send();

  request.onreadystatechange = function () {
    if (request.readyState !== 4) return;

    if (request.status === 200) {
      try {
        let objData = JSON.parse(request.responseText);

        if (objData.status) {
          let html = "";

          if (objData.data && objData.data.length > 0) {
            objData.data.forEach(function (item) {
              html += `
                                <tr>
                                    <td>${item.accion ?? ""}</td>
                                    <td>${item.descripcion ?? ""}</td>
                                    <td>${item.fechaAccion ?? ""}</td>
                                </tr>
                            `;
            });
          } else {
            html = `
                            <tr>
                                <td colspan="3" class="text-center">
                                    No hay historial registrado.
                                </td>
                            </tr>
                        `;
          }

          document.querySelector("#containerViewResponsable").innerHTML = html;

          $("#modalViewResponsable").modal("show");
        } else {
          swal(
            "Error",
            objData.msg || "No se pudo obtener el historial.",
            "error"
          );
        }
      } catch (error) {
        console.error("Error al procesar JSON:", error);
        console.error("Respuesta recibida:", request.responseText);

        swal("Error", "La respuesta del servidor no es válida.", "error");
      }
    } else {
      console.error("Error HTTP:", request.status);

      swal(
        "Error",
        "No se pudo consultar el historial del responsable.",
        "error"
      );
    }
  };
}

function fntSelectEscuelas() {
  let ajaxUrl = base_url + "/responsableseunt/getSelectEscuelas";

  let request = new XMLHttpRequest();

  request.open("GET", ajaxUrl, true);
  request.send();

  request.onreadystatechange = function () {
    if (request.readyState === 4) {
      if (request.status === 200) {
        try {
          let objData = JSON.parse(request.responseText);

          let selectEscuela = document.querySelector("#listEscuela");

          selectEscuela.innerHTML = "";

          let optionDefault = new Option("Seleccione una escuela", "");

          selectEscuela.add(optionDefault);

          objData.forEach(function (escuela) {
            let option = new Option(escuela.nombreEscuela, escuela.idEscuela);

            selectEscuela.add(option);
          });

          // Actualizar Select2 si está inicializado
          if (
            typeof $.fn.select2 === "function" &&
            $(selectEscuela).hasClass("select2-hidden-accessible")
          ) {
            $(selectEscuela).trigger("change");
          }

          console.log("Escuelas cargadas correctamente:", objData.length);
        } catch (error) {
          console.error("Error al procesar escuelas:", error);
          console.error(request.responseText);
        }
      } else {
        console.error("Error HTTP:", request.status);
      }
    }
  };
}
