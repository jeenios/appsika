<script>
    document.addEventListener('DOMContentLoaded', function() {
        const $ = id => document.getElementById(id);

        const form = $('formPenggajian');
        const tukang = $('user_id');
        const periode = $('periode_id');
        const upahLembur = $('upah_lembur');
        const upahLemburDisplay = $('upah_lembur_display');
        const btnSimpan = $('btnSimpan');
        const loadingData = $('loadingData');

        // Teks tombol asli (SIMPAN di tambah, UPDATE di edit)
        const labelTombol = btnSimpan.innerHTML;

        // Tarif lembur per jam
        const TARIF_LEMBUR = 25000;

        let requestController = null;

        const formatRupiah = angka => Number(angka || 0).toLocaleString('id-ID');

        function hitungGaji() {
            const hari = Number($('total_kehadiran').value) || 0;
            const harian = Number($('upah_harian').value) || 0;
            const jam = Number($('total_lembur').value) || 0;
            const perJam = Number(upahLembur.value) || 0;

            const totalUpah = hari * harian;
            const totalUpahLembur = jam * perJam;
            const totalGaji = totalUpah + totalUpahLembur;

            $('total_upah').value = totalUpah;
            $('total_gaji').value = totalGaji;

            $('upah_harian_display').value = formatRupiah(harian);
            $('total_upah_display').value = formatRupiah(totalUpah);
            $('total_lembur_rupiah').value = formatRupiah(totalUpahLembur);

            $('display_kehadiran').textContent = hari;
            $('display_lembur').textContent = jam;
            $('display_total_gaji').textContent = 'Rp ' + formatRupiah(totalGaji);
        }

        function isiData(data) {
            $('total_kehadiran').value = data.total_kehadiran ?? 0;
            $('upah_harian').value = data.upah_harian ?? 0;
            $('total_lembur').value = data.total_lembur ?? 0;

            const tarif = Number(data.upah_lembur) || TARIF_LEMBUR;
            upahLembur.value = tarif;
            upahLemburDisplay.value = formatRupiah(tarif);

            hitungGaji();
        }

        function selesaiMemuat() {
            loadingData.style.display = 'none';
            btnSimpan.disabled = false;
            btnSimpan.innerHTML = labelTombol;
        }

        async function ambilDataOtomatis() {
            if (requestController) requestController.abort();
            requestController = null;

            if (!tukang.value || !periode.value) {
                isiData({});
                selesaiMemuat();
                return;
            }

            const controller = new AbortController();
            requestController = controller;

            loadingData.style.display = 'block';
            btnSimpan.disabled = true;
            btnSimpan.innerHTML = '<i class="fa fa-spinner fa-spin"></i> MEMUAT DATA...';

            try {
                const params = new URLSearchParams({
                    user_id: tukang.value,
                    periode_id: periode.value
                });

                const response = await fetch("{{ route('penggajians.data-otomatis') }}?" + params, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: controller.signal
                });

                const data = await response.json();

                if (!response.ok) throw new Error(data.message || 'Gagal mengambil data.');

                isiData(data);
            } catch (error) {
                if (error.name === 'AbortError') return;

                console.error('Penggajian:', error);
                isiData({});
                alert('Gagal mengambil data penggajian: ' + error.message);
            } finally {
                if (requestController === controller) {
                    requestController = null;
                    selesaiMemuat();
                }
            }
        }

        // Upah lembur terisi otomatis, tidak bisa diketik
        upahLemburDisplay.readOnly = true;
        upahLemburDisplay.placeholder = 'Otomatis';

        tukang.addEventListener('change', ambilDataOtomatis);
        periode.addEventListener('change', ambilDataOtomatis);

        form.addEventListener('submit', function(event) {
            if (requestController || !tukang.value || !periode.value) {
                event.preventDefault();
                return;
            }
            hitungGaji();
        });

        // Nilai awal (buang desimal ,00)
        const awal = Number(upahLembur.value) || TARIF_LEMBUR;
        upahLembur.value = awal;
        upahLemburDisplay.value = formatRupiah(awal);

        hitungGaji();

        if (tukang.value && periode.value) ambilDataOtomatis();
    });
</script>
