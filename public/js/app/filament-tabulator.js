// resources/js/filament-tabulator.js

export function initTabulator(containerId, columns, rows) {
    return new Tabulator(`#${containerId}`, {
        data: rows,
        columns: columns,
        layout: "fitData",
        pagination: "local",
        paginationSize: 10,
        height: "400px",
        responsiveLayout: "collapse"
    });
}
