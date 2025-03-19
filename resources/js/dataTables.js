import { DataTable } from "simple-datatables";
import "simple-datatables/dist/style.css";

document.addEventListener("DOMContentLoaded", function () {
    const table = document.getElementById("data-table");
    const headerCount = table.querySelectorAll("thead th")?.length;
    const actionColumnIndex = headerCount - 1;

    if (table) {
        const dataTable = new DataTable("#data-table", {
            header: true,
            searchable: true,
            sortable: true,
            perPage: 10,
            perPageSelect: [5, 10, 20, 50],
            firstLast: true,
            fixedHeight: true,
            classes: {
                active: "datatable-active",
                bottom: "datatable-bottom",
                container: "overflow-x-auto",
                cursor: "datatable-cursor",
                dropdown: "datatable-dropdown",
                ellipsis: "datatable-ellipsis",
                empty: "datatable-empty",
                headercontainer: "datatable-headercontainer",
                info: "datatable-info",
                loading: "datatable-loading",
                pagination: "datatable-pagination",
                paginationList: "datatable-pagination-list",
                search: "datatable-search",
                selector: "border-1 border-gray-500 rounded-sm p-1 bg-white",
                sorter: "datatable-sorter",
                table: "datatable-table",
                top: "mb-2 flex flex-col md:flex-row justify-between gap-3",
                wrapper: "datatable-wrapper",
                input: "border-1 border-gray-500 rounded-sm p-1 bg-white",
            },
            labels: {
                placeholder: "Cari...",
                searchTitle: "Search within table",
                pageTitle: "Halaman {page}",
                perPage: "entri per halaman",
                noRows: "Tidak ada entri ditemukan",
                info: "Menampilkan {start} hingga {end} dari {rows} entri",
                noResults: "Tidak ada hasil yang cocok dengan pencarian Anda",
            },
            columns: [{ select: actionColumnIndex, type: "html", sortable: false }],
        });

        dataTable.refresh();
    }
});
