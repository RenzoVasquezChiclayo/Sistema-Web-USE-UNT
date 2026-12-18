document.addEventListener("DOMContentLoaded", function () {
    let searchInput = document.getElementById("searchBox");
    let searchButton = document.getElementById("searchButton");
    let industrySelect = document.getElementById("industrySelect");
    let industryButton = document.getElementById("industryButton");

    function fetchResults(query) {
        fetch(`${base_url}/buscar/buscar?query=${encodeURIComponent(query)}`, {
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(response => response.json())
        .then(data => {
            updateTable(data.results);
        })
        .catch(error => console.error("Error al obtener datos:", error));
    }

    function fetchIndustryResults(industry) {
        fetch(`${base_url}/buscar/buscar?industry=${encodeURIComponent(industry)}`, {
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
                let logoHtml = item.logo ? 
                `<img src="${item.logo}" alt="Logo" style="width: 50px; height: 50px;">` : 
                `<span>Sin logo</span>`;

            let workHoursHtml = item.workHours ? item.workHours : "<strong>No especificado</strong>";

                let row = `
                    <tr>
                         <td>${logoHtml}</td>
                        <td>${item.title}</td>
                        <td>${item.company}</td>
                        <td>${item.totalJobOpenings ?? 'N/A'}</td>
                        <td>${workHoursHtml}</td>
                        <td><a href="${item.url}" target="_blank">${item.url}</a></td>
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

    industryButton.addEventListener("click", function () {
        let industry = industrySelect.value;
        if (industry !== "") {
            fetchIndustryResults(industry);
        }
    });

    searchInput.addEventListener("keypress", function (e) {
        if (e.key === "Enter") {
            searchButton.click();
        }
    });
});
