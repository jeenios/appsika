{{-- add --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const tukang = document.getElementById('tukang_id');
        const periode = document.getElementById('periode_id');

        const kehadiran = document.getElementById('total_kehadiran');
        const upahHarian = document.getElementById('upah_harian');
        const totalUpah = document.getElementById('total_upah');

        const totalLembur = document.getElementById('total_lembur');
        const upahLembur = document.getElementById('upah_lembur');
        const totalGaji = document.getElementById('total_gaji');

        const upahHarianDisplay = document.getElementById('upah_harian_display');
        const totalUpahDisplay = document.getElementById('total_upah_display');
        const upahLemburDisplay = document.getElementById('upah_lembur_display');
        const totalLemburRupiah = document.getElementById('total_lembur_rupiah');

        const displayKehadiran = document.getElementById('display_kehadiran');
        const displayLembur = document.getElementById('display_lembur');
        const displayTotalGaji = document.getElementById('display_total_gaji');

        const btnSimpan = document.getElementById('btnSimpan');
        const loadingData = document.getElementById('loadingData');

        let requestController = null;

        function formatRupiah(angka) {
            return Number(angka || 0).toLocaleString('id-ID');
        }

        function ambilAngka(nilai) {
            return Number(String(nilai).replace(/[^\d]/g, '')) || 0;
        }

        // Hitung total gaji
        function hitungGaji() {

            const jumlahKehadiran = Number(kehadiran.value) || 0;
            const nominalHarian = Number(upahHarian.value) || 0;
            const jumlahLembur = Number(totalLembur.value) || 0;
            const nominalLembur = Number(upahLembur.value) || 0;

            const hasilUpah = jumlahKehadiran * nominalHarian;
            const hasilLembur = jumlahLembur * nominalLembur;
            const hasilGaji = hasilUpah + hasilLembur;

            totalUpah.value = hasilUpah;
            totalGaji.value = hasilGaji;

            upahHarianDisplay.value = formatRupiah(nominalHarian);
            totalUpahDisplay.value = formatRupiah(hasilUpah);
            totalLemburRupiah.value = formatRupiah(hasilLembur);

            displayKehadiran.textContent = jumlahKehadiran;
            displayLembur.textContent = jumlahLembur;
            displayTotalGaji.textContent = 'Rp ' + formatRupiah(hasilGaji);
        }

        function resetData() {
            kehadiran.value = 0;
            upahHarian.value = 0;
            totalUpah.value = 0;
            totalLembur.value = 0;

            hitungGaji();
        }

        // Ambil data kehadiran dan jam lembur secara otomatis
        async function ambilDataOtomatis() {

            if (requestController) {
                requestController.abort();
                requestController = null;
            }

            if (!tukang.value || !periode.value) {
                resetData();
                loadingData.style.display = 'none';
                return;
            }

            const currentController = new AbortController();
            requestController = currentController;

            btnSimpan.disabled = true;
            loadingData.style.display = 'block';

            btnSimpan.innerHTML =
                '<i class="fa fa-spinner fa-spin"></i> MEMUAT DATA...';

            try {

                const params = new URLSearchParams({
                    tukang_id: tukang.value,
                    periode_id: periode.value
                });

                const url = "{{ route('penggajians.data-otomatis') }}?" + params.toString();

                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: currentController.signal
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Gagal mengambil data.');
                }

                kehadiran.value = data.total_kehadiran ?? 0;
                upahHarian.value = data.upah_harian ?? 0;
                totalLembur.value = data.total_lembur ?? 0;

                // Nominal lembur tidak wajib diisi.
                // Jika kosong, perhitungan lembur otomatis menjadi 0.
                hitungGaji();

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Penggajian:', error);

                resetData();

                alert('Gagal mengambil data penggajian. Silakan periksa data kehadiran dan lembur.');

            } finally {

                if (requestController === currentController) {

                    requestController = null;

                    loadingData.style.display = 'none';
                    btnSimpan.disabled = false;

                    btnSimpan.innerHTML =
                        '<i class="fa fa-save mr-1"></i> SIMPAN PENGGAJIAN';
                }
            }
        }

        // Input nominal upah lembur (opsional)
        upahLemburDisplay.addEventListener('input', function() {

            const angka = ambilAngka(this.value);

            upahLembur.value = angka;

            hitungGaji();
        });

        upahLemburDisplay.addEventListener('focus', function() {
            this.value = upahLembur.value || '';
        });

        upahLemburDisplay.addEventListener('blur', function() {

            const angka = ambilAngka(this.value);

            upahLembur.value = angka;
            this.value = angka > 0 ? formatRupiah(angka) : '';

            hitungGaji();
        });

        // Dropdown berubah
        tukang.addEventListener('change', ambilDataOtomatis);
        periode.addEventListener('change', ambilDataOtomatis);

        // Validasi sebelum menyimpan
        document.getElementById('formPenggajian').addEventListener('submit', function(event) {

            if (requestController || !tukang.value || !periode.value) {
                event.preventDefault();
                return;
            }

            // Kosong dianggap 0, bukan error
            upahLembur.value = ambilAngka(upahLemburDisplay.value);

            // Hitung ulang sebelum dikirim
            hitungGaji();
        });

        // Inisialisasi nilai awal
        const nilaiAwalLembur = Number(upahLembur.value) || 0;

        upahLemburDisplay.value = nilaiAwalLembur > 0 ?
            formatRupiah(nilaiAwalLembur) :
            '';

        hitungGaji();

        if (tukang.value && periode.value) {
            ambilDataOtomatis();
        }

    });
</script>

{{-- edit --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const tukang = document.getElementById('tukang_id');
        const periode = document.getElementById('periode_id');

        const kehadiran = document.getElementById('total_kehadiran');
        const upahHarian = document.getElementById('upah_harian');
        const totalUpah = document.getElementById('total_upah');

        const totalLembur = document.getElementById('total_lembur');
        const upahLembur = document.getElementById('upah_lembur');
        const totalGaji = document.getElementById('total_gaji');

        const upahHarianDisplay = document.getElementById('upah_harian_display');
        const totalUpahDisplay = document.getElementById('total_upah_display');
        const upahLemburDisplay = document.getElementById('upah_lembur_display');
        const totalLemburRupiah = document.getElementById('total_lembur_rupiah');

        const displayKehadiran = document.getElementById('display_kehadiran');
        const displayLembur = document.getElementById('display_lembur');
        const displayTotalGaji = document.getElementById('display_total_gaji');

        const btnSimpan = document.getElementById('btnSimpan');
        const loadingData = document.getElementById('loadingData');

        let requestController = null;

        function formatRupiah(angka) {
            return Number(angka || 0).toLocaleString('id-ID');
        }

        function ambilAngka(nilai) {
            return Number(String(nilai).replace(/[^\d]/g, '')) || 0;
        }

        // Hitung total gaji
        function hitungGaji() {

            const jumlahKehadiran = Number(kehadiran.value) || 0;
            const nominalHarian = Number(upahHarian.value) || 0;
            const jumlahLembur = Number(totalLembur.value) || 0;
            const nominalLembur = Number(upahLembur.value) || 0;

            const hasilUpah = jumlahKehadiran * nominalHarian;
            const hasilLembur = jumlahLembur * nominalLembur;
            const hasilGaji = hasilUpah + hasilLembur;

            totalUpah.value = hasilUpah;
            totalGaji.value = hasilGaji;

            upahHarianDisplay.value = formatRupiah(nominalHarian);
            totalUpahDisplay.value = formatRupiah(hasilUpah);
            totalLemburRupiah.value = formatRupiah(hasilLembur);

            displayKehadiran.textContent = jumlahKehadiran;
            displayLembur.textContent = jumlahLembur;
            displayTotalGaji.textContent = 'Rp ' + formatRupiah(hasilGaji);
        }

        // Reset data aktivitas
        function resetData() {
            kehadiran.value = 0;
            upahHarian.value = 0;
            totalUpah.value = 0;
            totalLembur.value = 0;

            hitungGaji();
        }

        // Ambil data kehadiran dan lembur otomatis
        async function ambilDataOtomatis() {

            if (requestController) {
                requestController.abort();
                requestController = null;
            }

            if (!tukang.value || !periode.value) {
                resetData();
                loadingData.style.display = 'none';
                return;
            }

            const currentController = new AbortController();
            requestController = currentController;

            btnSimpan.disabled = true;
            loadingData.style.display = 'block';

            btnSimpan.innerHTML =
                '<i class="fa fa-spinner fa-spin"></i> MEMUAT DATA...';

            try {

                const params = new URLSearchParams({
                    tukang_id: tukang.value,
                    periode_id: periode.value
                });

                const url = "{{ route('penggajians.data-otomatis') }}?" + params.toString();

                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: currentController.signal
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Gagal mengambil data.');
                }

                kehadiran.value = data.total_kehadiran ?? 0;
                upahHarian.value = data.upah_harian ?? 0;
                totalLembur.value = data.total_lembur ?? 0;

                hitungGaji();

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Penggajian:', error);

                resetData();

                alert('Gagal mengambil data penggajian. Silakan periksa data kehadiran dan lembur.');

            } finally {

                if (requestController === currentController) {

                    requestController = null;

                    loadingData.style.display = 'none';
                    btnSimpan.disabled = false;

                    btnSimpan.innerHTML =
                        '<i class="fa fa-save mr-1"></i> UPDATE PENGGAJIAN';
                }
            }
        }

        // Input nominal upah lembur opsional
        upahLemburDisplay.addEventListener('input', function() {

            const angka = ambilAngka(this.value);

            upahLembur.value = angka;

            hitungGaji();
        });

        upahLemburDisplay.addEventListener('focus', function() {
            this.value = upahLembur.value || '';
        });

        upahLemburDisplay.addEventListener('blur', function() {

            const angka = ambilAngka(this.value);

            upahLembur.value = angka;
            this.value = angka > 0 ? formatRupiah(angka) : '';

            hitungGaji();
        });

        // Dropdown berubah
        tukang.addEventListener('change', ambilDataOtomatis);
        periode.addEventListener('change', ambilDataOtomatis);

        // Validasi sebelum update
        document.getElementById('formPenggajian').addEventListener('submit', function(event) {

            if (requestController || !tukang.value || !periode.value) {
                event.preventDefault();
                return;
            }

            // Nominal lembur kosong dianggap 0
            upahLembur.value = ambilAngka(upahLemburDisplay.value);

            hitungGaji();
        });

        // Inisialisasi nominal lembur
        const nilaiAwalLembur = Number(upahLembur.value) || 0;

        upahLemburDisplay.value = nilaiAwalLembur > 0 ?
            formatRupiah(nilaiAwalLembur) :
            '';

        hitungGaji();

    });
</script>
