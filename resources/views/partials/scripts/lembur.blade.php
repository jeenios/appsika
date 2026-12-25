<script>
    document.addEventListener('DOMContentLoaded', function() {

        const selectTukang = document.getElementById('user_id');
        const namaProyek = document.getElementById('nama_proyek');

        const jamMulai = document.getElementById('jam_mulai');
        const jamSelesai = document.getElementById('jam_selesai');

        const totalJamInput = document.getElementById('total_jam');
        const estimasiUpah = document.getElementById('estimasi_upah');

        const tarifPerJam = 25000;

        function formatRupiah(angka) {
            return 'Rp' + Math.round(angka).toLocaleString('id-ID');
        }

        // Menampilkan nama proyek berdasarkan tukang
        function tampilkanProyek() {
            const option = selectTukang.options[selectTukang.selectedIndex];

            namaProyek.value = option && option.value ?
                option.dataset.proyek || '-' :
                '';
        }

        // Menghitung total jam dan estimasi upah lembur
        function hitungLembur() {

            if (!jamMulai.value || !jamSelesai.value) {
                totalJamInput.value = '0 Jam';
                estimasiUpah.value = 'Rp0';
                return;
            }

            const [mulaiJam, mulaiMenit] = jamMulai.value.split(':').map(Number);
            const [selesaiJam, selesaiMenit] = jamSelesai.value.split(':').map(Number);

            let mulai = (mulaiJam * 60) + mulaiMenit;
            let selesai = (selesaiJam * 60) + selesaiMenit;

            // Mendukung lembur melewati tengah malam
            if (selesai <= mulai) {
                selesai += 1440;
            }

            const menit = selesai - mulai;
            const jam = menit / 60;
            const upah = jam * tarifPerJam;

            totalJamInput.value = jam.toFixed(2) + ' Jam';
            estimasiUpah.value = formatRupiah(upah);
        }

        // Event listener
        selectTukang.addEventListener('change', tampilkanProyek);
        jamMulai.addEventListener('change', hitungLembur);
        jamSelesai.addEventListener('change', hitungLembur);

        // Jalankan saat halaman dibuka (Add maupun Edit)
        tampilkanProyek();
        hitungLembur();

    });
</script>
