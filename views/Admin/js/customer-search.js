
document.addEventListener("DOMContentLoaded", function () {

    const searchForm = document.getElementById("customerSearchForm");
    const searchInput = document.getElementById("customerSearchInput");
    const tableBody = document.getElementById("customerTableBody");
    const message = document.getElementById("customerSearchMessage");

    let searchTimer;
    let currentRequest;

    function createCell(row, value) {

        const cell = document.createElement("td");

        cell.textContent = value ?? "";

        row.appendChild(cell);

    }


    function createHiddenInput(form, name, value) {

        const input = document.createElement("input");

        input.type = "hidden";
        input.name = name;
        input.value = value;

        form.appendChild(input);

    }


    function displayCustomers(customers) {

        tableBody.innerHTML = "";

        if (customers.length === 0) {

            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 7;
            cell.textContent = "No customers found.";
            cell.style.textAlign = "center";

            row.appendChild(cell);
            tableBody.appendChild(row);

            return;
        }

        customers.forEach(function (customer) {

            const row = document.createElement("tr");

            createCell(row, customer.customer_id);
            createCell(row, customer.customer_name);
            createCell(row, customer.customer_email);
            createCell(row, customer.customer_phone);
            createCell(row, customer.gender);
            createCell(row, customer.status);

            const actionCell = document.createElement("td");

            const form = document.createElement("form");

            form.method = "POST";
            form.action = "/cineVerse/cineVerse/controllers/manageCustomers.php";

            createHiddenInput(form, "customer_id", customer.customer_id);

            createHiddenInput(
                form,
                "status",
                customer.status === "active" ? "inactive" : "active"
            );

            createHiddenInput(
                form,
                "search",
                searchInput.value.trim()
            );

            const button = document.createElement("button");

            button.type = "submit";

            button.textContent =
                customer.status === "active" ? "Deactivate" : "Activate";

            form.appendChild(button);
            actionCell.appendChild(form);
            row.appendChild(actionCell);

            tableBody.appendChild(row);

        });

    }


    async function searchCustomers() {

        if (currentRequest) {
            currentRequest.abort();
        }

        currentRequest = new AbortController();

        const searchTerm = searchInput.value.trim();

        message.textContent = "Searching...";

        try {

            const url =
                "/cineVerse/cineVerse/controllers/searchCustomersAjax.php?search="
                + encodeURIComponent(searchTerm);

            const response = await fetch(url, {
                method: "GET",
                headers: {
                    "Accept": "application/json"
                },
                signal: currentRequest.signal
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || "Search failed.");
            }

            displayCustomers(data.customers);

            message.textContent =
                data.customers.length + " customer(s) found.";

        }
        catch (error) {

            if (error.name === "AbortError") {
                return;
            }

            message.textContent = error.message;

        }

    }


    // Search without refreshing the page
    searchInput.addEventListener("input", function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(searchCustomers, 300);

    });


    // Handle Search Button
    searchForm.addEventListener("submit", function (event) {

        event.preventDefault();

        clearTimeout(searchTimer);

        searchCustomers();

    });

});
