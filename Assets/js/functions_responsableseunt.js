let tableResponsables;
let rowTable = "";
let divLoading = document.querySelector("#divLoading");
let tableExportacion = null;
let formatoExportacion = "";
let tituloExportacion = "";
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
          text: "<i class='fas fa-file-excel'></i> Excel",
          className: "btn btn-success",
          action: function () {
            abrirModalExportacion("excel");
          },
        },
        {
          text: "<i class='fas fa-file-pdf'></i> PDF",
          className: "btn btn-danger",
          action: function () {
            abrirModalExportacion("pdf");
          },
        },
        ,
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

    // Mostrar u ocultar selector de escuela
    let radiosReporte = document.querySelectorAll(
      'input[name="tipoReporteExportacion"]'
    );

    radiosReporte.forEach(function (radio) {
      radio.addEventListener("change", function () {
        let containerEscuela = document.querySelector(
          "#containerEscuelaExportacion"
        );

        if (this.value === "escuela") {
          containerEscuela.style.display = "block";
        } else {
          containerEscuela.style.display = "none";
        }
      });
    });

    // Evento para generar reporte
    document
      .querySelector("#btnGenerarReporte")
      .addEventListener("click", function () {
        let tipoReporte = document.querySelector(
          'input[name="tipoReporteExportacion"]:checked'
        ).value;

        // REPORTE GENERAL
        if (tipoReporte === "general") {
          let arrData = tableResponsables
            .api()
            .rows({
              search: "applied",
              order: "applied",
            })
            .data()
            .toArray();

          if (arrData.length === 0) {
            swal(
              "Sin registros",
              "No existen responsables para exportar.",
              "info"
            );

            return;
          }

          ejecutarExportacion(arrData, "general");
        }

        // REPORTE POR ESCUELA
        else if (tipoReporte === "escuela") {
          let idEscuela = document.querySelector(
            "#listEscuelaExportacion"
          ).value;

          if (idEscuela === "") {
            swal("Atención", "Seleccione una escuela profesional.", "warning");

            return;
          }

          exportarHistorialEscuela(idEscuela);
        }
      });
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

        if (
          strDni === "" ||
          strNombres === "" ||
          ((tipoOperacion === "NUEVO" || tipoOperacion === "REASIGNAR") &&
            intEscuela === "")
        ) {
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
    if (request.readyState === 4 && request.status === 200) {
      try {
        let objData = JSON.parse(request.responseText);

        let selectEscuela = document.querySelector("#listEscuela");
        let selectExportacion = document.querySelector(
          "#listEscuelaExportacion"
        );

        if (selectEscuela) {
          selectEscuela.innerHTML = "";
          selectEscuela.add(new Option("Seleccione una escuela", ""));
        }

        if (selectExportacion) {
          selectExportacion.innerHTML = "";
          selectExportacion.add(new Option("Seleccione una escuela", ""));
        }

        objData.forEach(function (escuela) {
          if (selectEscuela) {
            selectEscuela.add(
              new Option(escuela.nombreEscuela, escuela.idEscuela)
            );
          }

          if (selectExportacion) {
            selectExportacion.add(
              new Option(escuela.nombreEscuela, escuela.idEscuela)
            );
          }
        });
      } catch (error) {
        console.error("Error al cargar escuelas:", error);
        console.error(request.responseText);
      }
    }
  };
}


// Abrir modal de exportación
function abrirModalExportacion(formato) {
  formatoExportacion = formato;

  // Reiniciar selección
  document.querySelector("#reporteGeneral").checked = true;
  document.querySelector("#reporteEscuela").checked = false;

  document.querySelector("#containerEscuelaExportacion").style.display = "none";
  document.querySelector("#listEscuelaExportacion").value = "";

  // Cambiar título según formato
  let titulo = formato === "pdf" ? "PDF" : "Excel";

  document.querySelector("#titleModalExportar").innerHTML =
    "<i class='fas fa-file-export'></i> Exportar reporte en " + titulo;

  $("#modalExportarResponsables").modal("show");
}

// Inicializar tabla temporal para exportación
function inicializarTablaExportacion() {
  if (tableExportacion !== null) {
    return;
  }

  tableExportacion = $("#tableExportacion").DataTable({
    data: [],

    columns: [
      { data: "id" },
      { data: "dni" },
      { data: "nombres" },
      { data: "nombreEscuela" },
      { data: "fechaInicio" },
      { data: "fechaFin" },
      { data: "estadoTexto" },
    ],

    dom: "B",

    buttons: [
      {
        extend: "excelHtml5",
        title: function () {
          return tituloExportacion;
        },
        exportOptions: {
          columns: [0, 1, 2, 3, 4, 5, 6],
          stripHtml: true,
        },
      },

      {
        extend: "pdfHtml5",
        title: function () {
          return tituloExportacion;
        },
        orientation: "landscape",
        pageSize: "A4",
        exportOptions: {
          columns: [0, 1, 2, 3, 4, 5, 6],
          stripHtml: true,
        },
      },
    ],

    paging: false,
    searching: false,
    ordering: false,
    info: false,
    responsive: false,
  });
}

// Generar archivo PDF o Excel
function ejecutarExportacion(arrData, tipoReporte) {
  inicializarTablaExportacion();

  // Preparar título
  tituloExportacion =
    tipoReporte === "general"
      ? "Reporte General de Responsables SEUNT"
      : "Historial de Responsables por Escuela SEUNT";

  // Limpiar tabla anterior
  tableExportacion.clear();

  // Preparar los datos
  let datosExportacion = arrData.map(function (item) {
    return {
      id: item.idResponsable || item.idAsignacion || "",
      dni: item.dni || "",
      nombres: item.nombres || "",
      nombreEscuela: item.nombreEscuela || "Sin asignación",
      fechaInicio: item.fechaInicio || "",
      fechaFin: item.fechaFin || "",
      estadoTexto: item.estadoTexto || "",
    };
  });

  // Agregar datos y dibujar tabla
  tableExportacion.rows.add(datosExportacion).draw();

  // Cerrar modal
  $("#modalExportarResponsables").modal("hide");

  // Seleccionar botón correspondiente
  let indiceBoton = formatoExportacion === "excel" ? 0 : 1;

  // Ejecutar exportación
  tableExportacion.button(indiceBoton).trigger();
}

// Obtener historial de una escuela
function exportarHistorialEscuela(idEscuela) {
  let ajaxUrl = base_url + "/responsableseunt/getHistorialEscuela/" + idEscuela;

  $.ajax({
    url: ajaxUrl,
    type: "GET",
    dataType: "json",

    success: function (objData) {
      if (objData.status) {
        if (objData.data.length === 0) {
          swal(
            "Sin registros",
            "La escuela seleccionada no tiene historial de responsables.",
            "info"
          );

          return;
        }

        ejecutarExportacion(objData.data, "escuela");
      } else {
        swal(
          "Error",
          objData.msg || "No se pudo obtener el historial.",
          "error"
        );
      }
    },

    error: function (error) {
      console.error(error);

      swal(
        "Error",
        "Ocurrió un problema al consultar el historial de la escuela.",
        "error"
      );
    },
  });
}
