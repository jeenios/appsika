<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
<script>
    (function() {
        const $ = id => document.getElementById(id);
        const reader = new Html5Qrcode('qrReader');
        const tukangLogin = @json(auth('tukang')->check());
        let proyek = null,
            posisi = null,
            scanning = false,
            daftar = [];

        function status(pesan, kelas) {
            $('qrStatus').textContent = pesan;
            $('qrStatus').className = 'small mt-2 text-' + kelas;
        }

        function reset() {
            proyek = null;
            daftar = [];
            $('kode_qr').value = '';
            $('namaProyek').value = '';
            $('tukang_id').replaceChildren(new Option('Scan QR terlebih dahulu', ''));
            $('tukang_id').disabled = true;
            cek();
        }

        function opsiTukang(t) {
            let label = t.nama;
            if (t.aksi === 'keluar') label += ' (check in ' + t.jam_masuk + ')';
            if (t.aksi === 'selesai') label += ' (absen hari ini selesai)';
            const opsi = new Option(label, t.id);
            opsi.disabled = t.aksi === 'selesai';
            return opsi;
        }

        async function verifikasi(kode, tukangLama) {
            reset();
            status('Memeriksa QR...', 'muted');
            try {
                const res = await fetch("{{ route('kehadirans.verifikasi-qr') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('#formKehadiran [name=_token]').value
                    },
                    body: JSON.stringify({
                        kode_qr: kode
                    })
                });
                const data = await res.json();
                if (!res.ok) return status(data.message, 'danger');

                proyek = data.proyek;
                daftar = data.tukangs;
                $('kode_qr').value = kode;
                $('namaProyek').value = proyek.nama_proyek;
                $('tukang_id').replaceChildren(new Option('Pilih Tukang', ''), ...daftar.map(opsiTukang));
                $('tukang_id').disabled = false;
                if (tukangLama) $('tukang_id').value = tukangLama;

                // Tukang yang login langsung terpilih.
                if (tukangLogin && daftar.length === 1 && daftar[0].aksi !== 'selesai') {
                    $('tukang_id').value = daftar[0].id;
                }

                status('QR cocok: ' + proyek.nama_proyek, 'success');
                cek();
            } catch (e) {
                status('Gagal memeriksa QR. Muat ulang halaman lalu coba lagi.', 'danger');
            }
        }

        async function stopKamera() {
            if (!scanning) return;
            scanning = false;
            await reader.stop();
            reader.clear();
        }

        $('btnScan').addEventListener('click', async () => {
            if (scanning) return stopKamera();
            reset();
            try {
                scanning = true;
                await reader.start({
                    facingMode: 'environment'
                }, {
                    fps: 10,
                    qrbox: 220
                }, async kode => {
                    if (!scanning) return;
                    await stopKamera();
                    verifikasi(kode);
                });
            } catch (e) {
                scanning = false;
                status('Kamera tidak bisa dibuka. Izinkan akses kamera atau upload foto.', 'danger');
            }
        });

        $('qrFile').addEventListener('change', async e => {
            const file = e.target.files[0];
            if (!file) return;
            await stopKamera();
            reset();
            try {
                verifikasi(await reader.scanFile(file, false));
            } catch (err) {
                status('QR Code tidak terbaca pada foto.', 'danger');
            }
            e.target.value = '';
        });

        function jarak(lat1, lon1, lat2, lon2) {
            const rad = d => d * Math.PI / 180;
            const a = Math.sin(rad(lat2 - lat1) / 2) ** 2 +
                Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(rad(lon2 - lon1) / 2) ** 2;
            return 2 * 6371000 * Math.asin(Math.min(1, Math.sqrt(a)));
        }

        function tampil(kelas, judul, pesan) {
            $('locationCard').className = 'location-card mb-3 ' + kelas;
            $('locationTitle').textContent = judul;
            $('statusLokasi').textContent = pesan;
        }

        function cek() {
            let valid = false;

            if (posisi) {
                const koordinat = posisi.latitude.toFixed(6) + ', ' + posisi.longitude.toFixed(6);

                if (!proyek) {
                    tampil('', 'Lokasi Didapat', koordinat + '. Scan QR untuk cek radius.');
                } else if (proyek.latitude === null || proyek.longitude === null) {
                    tampil('error', 'Lokasi Proyek Belum Diatur', 'Isi koordinat di Data Proyek.');
                } else {
                    const m = jarak(posisi.latitude, posisi.longitude, proyek.latitude, proyek.longitude);
                    valid = m <= Number(proyek.radius);
                    tampil(valid ? 'success' : 'error',
                        valid ? 'Dalam Radius Proyek' : 'Di Luar Radius Proyek',
                        'Jarak ' + Math.round(m) + ' m, maksimal ' + Math.round(proyek.radius) + ' m (' +
                        koordinat + ')');
                }
            }

            const tukang = daftar.find(t => String(t.id) === $('tukang_id').value);
            const aksi = tukang ? tukang.aksi : '';

            $('aksi').value = aksi;
            $('boxStatus').hidden = aksi !== 'masuk';
            $('status_kehadiran').disabled = aksi !== 'masuk';
            $('btnSimpan').textContent = aksi === 'masuk' ? 'CHECK IN' : aksi === 'keluar' ? 'CHECK OUT' : 'SIMPAN';
            $('btnSimpan').disabled = !(valid && (aksi === 'masuk' || aksi === 'keluar'));
        }

        $('tukang_id').addEventListener('change', cek);
        $('formKehadiran').addEventListener('submit', () => $('btnSimpan').disabled = true);

        $('btnLokasi').addEventListener('click', () => {
            if (!navigator.geolocation) return tampil('error', 'Tidak Didukung',
                'Browser tidak mendukung lokasi.');
            tampil('loading', 'Mengambil Lokasi...', 'Mohon tunggu.');

            navigator.geolocation.getCurrentPosition(pos => {
                posisi = pos.coords;
                $('latitude').value = posisi.latitude;
                $('longitude').value = posisi.longitude;
                cek();
            }, () => {
                posisi = null;
                $('latitude').value = $('longitude').value = '';
                cek();
                tampil('error', 'Lokasi Gagal Diambil', 'Aktifkan GPS dan izinkan akses lokasi.');
            }, {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            });
        });

        // isi ulang setelah validasi gagal
        const kodeLama = @json(old('kode_qr'));
        if (kodeLama) verifikasi(kodeLama, @json(old('tukang_id')));
    })();
</script>
