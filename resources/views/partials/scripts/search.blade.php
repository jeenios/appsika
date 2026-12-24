{{-- script js search --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const searchConfigs = [{
                input: 'userSearch',
                table: 'userTable',
                row: 'user-row'
            },
            {
                input: 'proyekSearch',
                table: 'proyekTable',
                row: 'proyek-row'
            },
            {
                input: 'tukangSearch',
                table: 'tukangTable',
                row: 'tukang-row'
            },
            {
                input: 'kehadiranSearch',
                table: 'kehadiranTable',
                row: 'kehadiran-row'
            },
            {
                input: 'lemburSearch',
                table: 'lemburTable',
                row: 'lembur-row'
            },
            {
                input: 'periodeSearch',
                table: 'periodeTable',
                row: 'periode-row'
            },
            {
                input: 'penggajianSearch',
                table: 'penggajianTable',
                row: 'penggajian-row'
            }
        ];

        searchConfigs.forEach(function(config) {

            const searchInput = document.getElementById(config.input);
            const table = document.getElementById(config.table);

            if (!searchInput || !table) return;

            const noResult = document.getElementById('noSearchResult');

            searchInput.addEventListener('input', function() {

                const keyword = this.value.toLowerCase().trim();

                const rows = table.querySelectorAll(
                    'tbody tr.' + config.row
                );

                let visibleCount = 0;

                rows.forEach(function(row) {

                    const match = row.textContent
                        .toLowerCase()
                        .includes(keyword);

                    row.style.display = match ? '' : 'none';

                    if (match) {
                        visibleCount++;
                    }

                });

                if (noResult) {
                    noResult.style.display =
                        visibleCount === 0 ? '' : 'none';
                }

            });

        });

    });
</script>
