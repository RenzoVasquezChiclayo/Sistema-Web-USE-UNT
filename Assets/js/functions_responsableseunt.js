let tableResponsableseunt;
let rowTable = "";
let divLoading = document.querySelector("#divLoading");
document.addEventListener(
  "DOMContentLoaded",
  function () {
    tableResponsableseunt = $("#tableResponsableseunt").dataTable({
      aProcessing: true,
      aServerSide: true,
      // "language": {
      //     "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
      // },
      ajax: {
        url: " " + base_url + "/Responsableseunt/getResponsable",
        dataSrc: "",
      },
      columns: [
        { data: "id" },
        { data: "dni" },
        { data: "nombre" },
        { data: "escuela" },
        { data: "fecha_registro"},
        { data: "status" },
        { data: "options" }
        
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
          titleAttr: "Esportar a Excel",
          className: "btn btn-success",
        },
        {
          extend: "pdfHtml5",
          text: "<i class='fas fa-file-pdf'></i> PDF",
          titleAttr: "Esportar a PDF",
          className: "btn btn-danger",
        },
        {
          extend: "csvHtml5",
          text: "<i class='fas fa-file-csv'></i> CSV",
          titleAttr: "Esportar a CSV",
          className: "btn btn-info",
        },
      ],
      resonsieve: "true",
      bDestroy: true,
      iDisplayLength: 10,
      order: [[0, "desc"]],
    });
    
    if (document.querySelector("#formResponsableseunt")) {
      let formResponsableseunt = document.querySelector("#formResponsableseunt");
      formResponsableseunt.onsubmit = function (e) {
        e.preventDefault();

        let strNombres = document.querySelector("#txtNombres").value;
        let strDni = document.querySelector("#txtDni").value;
        let strEscuela = document.querySelector("#txtEscuela").value;
        let strPassword = document.querySelector("#txtPassword").value;
        let intStatus = document.querySelector("#listStatus").value;

        if (
          strDni == "" ||
          strNombres == "" ||
          strEscuela == "" ||
          strPassword == ""
        ) {
          swal("Atención", "Todos los campos son obligatorios.", "error");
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
        let ajaxUrl = base_url + "/Responsableseunt/setResponsable";
        let formData = new FormData(formResponsableseunt);
        request.open("POST", ajaxUrl, true);
        request.send(formData);
        request.onreadystatechange = function () {
          if (request.readyState == 4 && request.status == 200) {
            let objData = JSON.parse(request.responseText);
            if (objData.status) {
              if (rowTable == "") {
                tableResponsableseunt.api().ajax.reload();
              } else {
                htmlStatus =
                  intStatus == 1
                    ? '<span class="badge badge-success">SI</span>'
                    : '<span class="badge badge-warning">NO</span>';
                rowTable.cells[1].textContent = strDni;
                rowTable.cells[2].textContent = strNombres;
                rowTable.cells[3].textContent = strEscuela;
                rowTable.cells[4].innerHTML = htmlStatus;
                rowTable = "";
              }
              $("#modalformResponsable").modal("hide");
              formResponsableseunt.reset();
              swal("Responsableseunt", objData.msg, "success");
            } else {
              swal("Error", objData.msg, "error");
            }
          }
          divLoading.style.display = "none";
          return false;
        };
      };
    }
    

  },
  false
);

function fntDelResponsable(id) {
  //let idUsuario = idpersona;
  swal(
    {
      title: "Eliminar Responsable",
      text: "¿Realmente quiere eliminar el responsable?",
      type: "warning",
      showCancelButton: true,
      confirmButtonText: "Si, eliminar!",
      cancelButtonText: "No, cancelar!",
      closeOnConfirm: false,
      closeOnCancel: true,
    },
    function (isConfirm) {
      if (isConfirm) {
        let request = window.XMLHttpRequest
          ? new XMLHttpRequest()
          : new ActiveXObject("Microsoft.XMLHTTP");
        let ajaxUrl = base_url + "/Responsableseunt/delResponsable/" + id;
        let strData = "id=" + id;
        request.open("POST", ajaxUrl, true);
        request.setRequestHeader(
          "Content-type",
          "application/x-www-form-urlencoded"
        );
        request.send(strData);
        request.onreadystatechange = function () {
          if (request.readyState == 4 && request.status == 200) {
            let objData = JSON.parse(request.responseText);
            if (objData.status) {
              swal("Eliminar!", objData.msg, "success");
              tableResponsableseunt.api().ajax.reload();
            } else {
              swal("Atención!", objData.msg, "error");
            }
          }
        };
      }
    }
  );
}

function fntEditResponsable(element, id) {
  rowTable = element.parentNode.parentNode.parentNode;
  document.querySelector("#titleModal").innerHTML = "Actualizar Responsable";
  document.querySelector(".modal-header").classList.replace("headerRegister", "headerUpdate");
  document.querySelector("#btnActionForm").classList.replace("btn-primary", "btn-info");
  document.querySelector("#btnText").innerHTML = "Actualizar";

  let request = window.XMLHttpRequest
    ? new XMLHttpRequest()
    : new ActiveXObject("Microsoft.XMLHTTP");
  let ajaxUrl = base_url + "/Responsableseunt/getResponsableById/" + id;
  request.open("GET", ajaxUrl, true);
  request.send();
  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      let objData = JSON.parse(request.responseText);

      if (objData.status) {
        document.querySelector("#idResponsableseunt").value = objData.data.id;
        document.querySelector("#txtNombres").value = objData.data.nombre;
        document.querySelector("#txtDni").value = objData.data.dni;
        document.querySelector("#txtEscuela").value = objData.data.escuela;
        document.querySelector("#txtPassword").value = objData.data.password;

        if (objData.data.status == 1) {
          document.querySelector("#listStatus").value = 1;
        } else {
          document.querySelector("#listStatus").value = 2;
        }
        $("#listStatus").selectpicker("render");
      }
    }

    $("#modalFormResponsable").modal("show");
  };
}

function openModal() {
  document.querySelector("#idResponsableseunt").value = "";
  document
    .querySelector(".modal-header")
    .classList.replace("headerUpdate", "headerRegister");
  document
    .querySelector("#btnActionForm")
    .classList.replace("btn-info", "btn-primary");
  document.querySelector("#btnText").innerHTML = "Guardar";
  document.querySelector("#titleModal").innerHTML = "Nuevo Responsable";
  document.querySelector("#formResponsableseunt").reset();
  $("#modalFormResponsable").modal("show");
}

