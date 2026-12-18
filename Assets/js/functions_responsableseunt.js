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
        url: " " + base_url + "/Responsableseunt/getResponsables",
        dataSrc: "",
      },
      columns: [
        { data: "idpersona" },
        { data: "dni" },
        { data: "nombres" },
        { data: "escuela" },
        { data: "status" },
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
                    ? '<span class="badge badge-success">Activo</span>'
                    : '<span class="badge badge-danger">Inactivo</span>';
                rowTable.cells[1].textContent = strDni;
                rowTable.cells[2].textContent = strNombres;
                rowTable.cells[3].textContent = strEscuela;
                rowTable.cells[4].textContent =
                  document.querySelector("#listRolid").selectedOptions[0].text;
                rowTable.cells[5].innerHTML = htmlStatus;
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

