document.addEventListener("DOMContentLoaded", function () {
  const searchInput = document.getElementById("searchBox");
  const escuelaSelect = document.getElementById("escuelaSelect");
  const escuelaButton = document.getElementById("escuelaButton");
  const tableBody = document.querySelector("#datatable tbody");

  if (!searchInput || !escuelaSelect || !escuelaButton || !tableBody) {
    console.error("No se encontraron todos los elementos del formulario.");
    return;
  }

  function validarAnio(anio) {
    if (anio === "") {
      return "Debes ingresar el año de egreso.";
    }

    if (!/^\d{4}$/.test(anio)) {
      return "El año debe contener exactamente 4 números.";
    }

    const numeroAnio = Number(anio);
    const anioActual = new Date().getFullYear();

    if (numeroAnio < 1900) {
      return "Ingresa un año válido desde 1900.";
    }

    if (numeroAnio > anioActual) {
      return "El año no puede ser mayor al año actual.";
    }

    return null;
  }

  // Permitir solamente números y máximo 4 dígitos
  searchInput.addEventListener("input", function () {
    this.value = this.value.replace(/[^0-9]/g, "").slice(0, 4);
  });

  // Evitar insertar contenido HTML proveniente de la API
  function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, function (char) {
      return {
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;",
      }[char];
    });
  }

  function actualizarTabla(results) {
    tableBody.innerHTML = "";

    if (!results || results.length === 0) {
      tableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center">
                        No se encontraron egresados.
                    </td>
                </tr>`;
      return;
    }

    results.forEach(function (item) {
      const row = document.createElement("tr");

      row.innerHTML = `
                <td>${escapeHTML(item.dni)}</td>
                <td>${escapeHTML(item.nombres)}</td>
                <td>${escapeHTML(item.celular)}</td>
                <td>${escapeHTML(item.direccion)}</td>
                <td>${escapeHTML(item.escuela)}</td>
                <td>${escapeHTML(item.matricula)}</td>
                <td>${escapeHTML(item.fecha_egreso)}</td>
                <td>${escapeHTML(item.email_institucional)}</td>
            `;

      tableBody.appendChild(row);
    });
  }

  async function consultarAPI() {
    const anio = searchInput.value.trim();
    const escuela = escuelaSelect.value;

    // Validar año
    const errorAnio = validarAnio(anio);

    if (errorAnio) {
      Swal.fire("Año no válido", errorAnio, "warning");
      searchInput.focus();
      return;
    }

    // Validar escuela
    if (escuela === "") {
      Swal.fire(
        "Escuela requerida",
        "Debes seleccionar una escuela.",
        "warning"
      );

      escuelaSelect.focus();
      return;
    }

    escuelaButton.disabled = true;

    tableBody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center">
                    <i class="fa fa-spinner fa-spin"></i>
                    Consultando egresados...
                    <br>
                    <small>La consulta puede tardar algunos segundos.</small>
                </td>
            </tr>`;

    try {
      // Enviar ambos parámetros en una sola petición
      const url = `${base_url}/apiegresados/consultar?anio=${encodeURIComponent(
        anio
      )}&escuela=${encodeURIComponent(escuela)}`;

      const response = await fetch(url, {
        method: "GET",
        headers: {
          "X-Requested-With": "XMLHttpRequest",
        },
      });

      const data = await response.json();

      if (!response.ok || !data.status) {
        throw new Error(data.msg || "Error al consultar la API.");
      }

      actualizarTabla(data.results);

      Swal.fire({
        icon: "success",
        title: "Consulta finalizada",
        text: `${data.results.length} egresados encontrados.`,
        timer: 2000,
        showConfirmButton: false,
      });
    } catch (error) {
      console.error("Error en consulta:", error);

      tableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center text-danger">
                        ${escapeHTML(error.message)}
                    </td>
                </tr>`;

      Swal.fire("Error", error.message, "error");
    } finally {
      escuelaButton.disabled = false;
    }
  }

  escuelaButton.addEventListener("click", consultarAPI);

  searchInput.addEventListener("keypress", function (e) {
    if (e.key === "Enter") {
      consultarAPI();
    }
  });
});
