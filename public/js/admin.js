document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("[data-table-search]").forEach(function (input) {
        const tableId = input.getAttribute("data-table-search");
        const table = document.getElementById(tableId);

        if (!table) return;

        const noResult = table.querySelector("[data-no-result]");

        input.addEventListener("input", function () {
            const keyword = this.value.toLowerCase().trim();
            const rows = table.querySelectorAll("tbody tr[data-searchable]");
            let visibleCount = 0;

            rows.forEach(function (row) {
                const match = row.textContent.toLowerCase().includes(keyword);

                row.style.display = match ? "" : "none";

                if (match) visibleCount++;
            });

            if (noResult) {
                noResult.style.display = visibleCount === 0 ? "" : "none";
            }
        });
    });
});
