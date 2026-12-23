document.addEventListener("DOMContentLoaded", function () {
    let searchInput = document.getElementById("searchBox");
    let searchButton = document.getElementById("searchButton");
    let escuelaSelect = document.getElementById("escuelaSelect");
    let escuelaButton = document.getElementById("escuelaButton");

    function fetchResults(query) {
        fetch(`${base_url}/apiegresados/apiegresados?query=${encodeURIComponent(query)}`, {
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(response => response.json())
        .then(data => {
            updateTable(data.results);
        })
        .catch(error => console.error("Error al obtener datos:", error));
    }

    function fetchEscuelaResults(escuela) {
        fetch(`${base_url}/apiegresados/apiegresados?escuela=${encodeURIComponent(escuela)}`, {
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(response => response.json())
        .then(data => {
            updateTable(data.results);
        })
        .catch(error => console.error("Error al obtener datos:", error));
    }

    function updateTable(results) {
        let tableBody = document.querySelector("#datatable tbody");
        tableBody.innerHTML = "";
        if (results.length > 0) {
            results.forEach(item => {
                let row = `
                    <tr>
                        <td>${item.nro_documento}</td>
                        <td>${item.nombres} ${item.apellidos}</td>
                        <td>${item.direccion}</td>
                        <td>${item.escuela}</td>
                        <td>${item.nro_matricula}</td>
                        <td>${item.fecha_egreso}</td>
                    </tr>
                `;
                tableBody.innerHTML += row;
            });
        } else {
            tableBody.innerHTML = `<tr><td colspan="3" class="text-center">No se encontraron resultados.</td></tr>`;
        }
    }

    searchButton.addEventListener("click", function () {
        let query = searchInput.value.trim();
        if (query !== "") {
            fetchResults(query);
        }
    });

    escuelaButton.addEventListener("click", function () {
        let industry = escuelaSelect.value;
        if (industry !== "") {
            fetchEscuelaResults(industry);
        }
    });

    searchInput.addEventListener("keypress", function (e) {
        if (e.key === "Enter") {
            searchButton.click();
        }
    });
});
