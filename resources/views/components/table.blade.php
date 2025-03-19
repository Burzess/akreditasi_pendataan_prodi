@props(['columns_db', 'columns', 'data', 'editRoute', 'actions', 'search'])

<div class="shadow-md bg-white sm:rounded-lg p-4">
    <!-- Search Bar -->
    @if ($search)
        <div class="flex justify-between items-center mb-4">
            <input type="text"
                class="search-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-64 p-2.5"
                placeholder="Cari..." oninput="searchTable(this)">
        </div>
    @endif

    <!-- Table -->
    <div class="relative sm:rounded-lg overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-800">
            <thead class="text-xs text-gray-700 uppercase bg-gray-200">
                <tr>
                    @foreach ($columns as $column)
                        <th scope="col" class="px-6 py-4">{{ $column }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="table-body">
                <!-- Data -->
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="w-full overflow-hidden">
        <div class="pagination-container pt-4 flex justify-center space-x-2 w-full flex-wrap md:flex-nowrap">
            <button class="prev-page px-3 py-2 bg-gray-300 text-gray-700 rounded md:px-4"
                onclick="prevPage()">⟨</button>
            <div class="page-numbers flex space-x-1 overflow-x-auto max-w-[250px] md:max-w-none"></div>
            <button class="next-page px-3 py-2 bg-gray-300 text-gray-700 rounded md:px-4"
                onclick="nextPage()">⟩</button>
        </div>
    </div>

</div>

<script>
    let data = @json($data);
    let columns = @json($columns_db);
    let editRoute = @json($editRoute);
    let actions = @json($actions);
    let currentPage = 1;
    let rowsPerPage = 10;
    let filteredData = [...data];

    function renderTable() {
        let tableBody = document.querySelector('.table-body');
        tableBody.innerHTML = "";

        if (filteredData.length === 0) {
            let tr = document.createElement("tr");
            tr.classList.add("border-b", "even:bg-gray-200", "odd:bg-white", "border-gray-200", "text-center",
                "text-gray-700", "font-semibold");

            let td = document.createElement("td");
            td.setAttribute("colspan", columns.length + 2);
            td.classList.add("px-6", "py-4");
            td.textContent = "Data Tidak Tersedia.";
            tr.appendChild(td);
            tableBody.appendChild(tr);
        } else {
            let start = (currentPage - 1) * rowsPerPage;
            let end = start + rowsPerPage;
            let paginatedData = filteredData.slice(start, end);

            paginatedData.forEach((row, index) => {
                let tr = document.createElement("tr");
                tr.classList.add("border-b", "even:bg-gray-200", "odd:bg-white", "border-gray-200");
                tr.dataset.id = row.id;

                let tdNo = document.createElement("td");
                tdNo.classList.add("px-6", "py-4");
                tdNo.textContent = start + index + 1;
                tr.appendChild(tdNo);

                columns.forEach(column => {
                    let td = document.createElement("td");
                    td.classList.add("px-6", "py-4");
                    td.textContent = row[column] || "-";
                    tr.appendChild(td);
                });

                if (actions) {
                    let tdActions = document.createElement("td");
                    tdActions.classList.add("px-6", "py-4", "flex", "gap-2");

                    let editUrl = editRoute.replace(':id', row.id);

                    tdActions.innerHTML = `
                        <a href="${editUrl}" class="bg-yellow-500 text-white px-4 py-2 rounded">Edit</a>
                        <button class="bg-red-500 text-white px-4 py-2 rounded" onclick="showDeleteModal(${row.id})">Hapus</button>
                    `;
                    tr.appendChild(tdActions);
                }

                tableBody.appendChild(tr);
            });
        }

        renderPagination();
    }

    function updateData(newData) {
        data = newData;
        filteredData = [...data];
        currentPage = 1;
        renderTable();
    }

    function searchTable(input) {
        let query = input.value.toLowerCase();
        filteredData = data.filter(row =>
            columns.some(column => row[column] && row[column].toString().toLowerCase().includes(query))
        );
        currentPage = 1;
        renderTable();
    }

    function prevPage() {
        if (currentPage > 1) {
            currentPage--;
            renderTable();
        }
    }

    function nextPage() {
        let totalPages = Math.ceil(filteredData.length / rowsPerPage);
        if (currentPage < totalPages) {
            currentPage++;
            renderTable();
        }
    }

    function renderPagination() {
        let totalPages = Math.ceil(filteredData.length / rowsPerPage);
        let paginationContainer = document.querySelector(".page-numbers");
        paginationContainer.innerHTML = "";

        let start = Math.max(1, currentPage - 1);
        let end = Math.min(totalPages, currentPage + 1);

        if (start > 1) {
            paginationContainer.appendChild(createPageButton(1));
            if (start > 2) paginationContainer.appendChild(createEllipsis());
        }

        for (let i = start; i <= end; i++) {
            paginationContainer.appendChild(createPageButton(i));
        }

        if (end < totalPages) {
            if (end < totalPages - 1) paginationContainer.appendChild(createEllipsis());
            paginationContainer.appendChild(createPageButton(totalPages));
        }
    }

    function createPageButton(page) {
        let button = document.createElement("button");
        button.textContent = page;
        button.classList.add("px-4", "py-2", "rounded", "border", "text-gray-700", "transition");
        if (page === currentPage) {
            button.classList.add("bg-gray-700", "text-white");
        } else {
            button.classList.add("hover:bg-gray-300");
        }
        button.addEventListener("click", () => {
            currentPage = page;
            renderTable();
        });
        return button;
    }

    function createEllipsis() {
        let span = document.createElement("span");
        span.textContent = "...";
        span.classList.add("px-3", "py-2", "text-gray-500");
        return span;
    }

    document.addEventListener("DOMContentLoaded", renderTable);
</script>
