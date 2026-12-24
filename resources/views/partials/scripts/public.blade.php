{{-- script js untuk absen tukang --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const tukangSelect = document.getElementById('tukang_id');
        const namaProyek = document.getElementById('namaProyek');

        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');

        const btnLokasi = document.getElementById('btnLokasi');
        const btnAbsen = document.getElementById('btnAbsen');

        const locationCard = document.getElementById('locationCard');
        const locationTitle = document.getElementById('locationTitle');
        const locationMessage = document.getElementById('locationMessage');
        const locationIcon = document.getElementById('locationIcon');

        const coordinateInfo = document.getElementById('coordinateInfo');
        const latitudeText = document.getElementById('latitudeText');
        const longitudeText = document.getElementById('longitudeText');

        const form = document.getElementById('formAbsensi');

        const historySection = document.getElementById('historySection');
        const historyContent = document.getElementById('historyContent');
        const historyTotal = document.getElementById('historyTotal');
        const historyNama = document.getElementById('historyNama');
        const historyPagination = document.getElementById('historyPagination');

        let lokasiDiambil = false;
        let sedangMengambilLokasi = false;

        let currentPage = 1;
        let lastPage = 1;
        let historyRequest = null;

        const historyUrlTemplate = @json(route('absen-tukang.riwayat', ['tukangId' => '__ID__']));

        // Jam berjalan berdasarkan waktu server.
        let serverTime = new Date({{ now()->timestamp * 1000 }});

        function updateClock() {
            serverTime = new Date(serverTime.getTime() + 1000);

            document.getElementById('waktuSekarang').textContent =
                serverTime.toLocaleTimeString('id-ID', {
                    hour12: false
                });

            document.getElementById('tanggalSekarang').textContent =
                serverTime.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                });
        }

        setInterval(updateClock, 1000);

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                } [char];
            });
        }

        function setLocationState(state, title, message, icon) {
            locationCard.className = 'location-panel ' + state;
            locationTitle.textContent = title;
            locationMessage.textContent = message;
            locationIcon.innerHTML = '<i class="fas ' + icon + '"></i>';
        }

        function resetLokasi() {
            lokasiDiambil = false;
            sedangMengambilLokasi = false;

            latitudeInput.value = '';
            longitudeInput.value = '';

            coordinateInfo.style.display = 'none';

            btnAbsen.disabled = true;
            btnLokasi.disabled = false;

            btnLokasi.innerHTML =
                '<i class="fas fa-location-arrow"></i> AMBIL LOKASI SAYA';

            setLocationState(
                '',
                'Lokasi belum diambil',
                'Tekan tombol di bawah untuk mengambil lokasi GPS Anda.',
                'fa-map-marker-alt'
            );
        }

        // RIWAYAT ABSENSI
        async function loadHistory(tukangId, page = 1) {
            if (!tukangId) {
                historySection.style.display = 'none';
                return;
            }

            if (historyRequest) {
                historyRequest.abort();
            }

            const controller = new AbortController();
            historyRequest = controller;

            historySection.style.display = 'block';

            historyNama.textContent =
                tukangSelect.options[tukangSelect.selectedIndex].text;

            historyContent.innerHTML = `
                <div class="history-loading">
                    <i class="fas fa-spinner fa-spin"></i>
                    Memuat riwayat...
                </div>
            `;

            historyPagination.style.display = 'none';

            try {
                const url = historyUrlTemplate.replace(
                    '__ID__',
                    encodeURIComponent(tukangId)
                ) + '?page=' + page;

                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil riwayat.');
                }

                const result = await response.json();

                if (tukangSelect.value !== tukangId) return;

                currentPage = result.current_page;
                lastPage = result.last_page;

                historyTotal.textContent =
                    result.total + ' Kehadiran';

                if (!result.data || result.data.length === 0) {
                    historyContent.innerHTML = `
                        <div class="history-empty">
                            <i class="far fa-calendar-times"></i>
                            <h6>Belum Ada Riwayat</h6>
                            <p>Belum terdapat catatan kehadiran untuk tukang ini.</p>
                        </div>
                    `;
                    return;
                }

                let rows = '';

                result.data.forEach(function(item) {
                    const status = String(item.status || '').toLowerCase();

                    let badgeClass = 'status-lain';

                    if (status === 'hadir') {
                        badgeClass = 'status-hadir';
                    }

                    if (status === 'terlambat') {
                        badgeClass = 'status-terlambat';
                    }

                    rows += `
                        <tr>
                            <td>
                                <div class="history-date">
                                    ${escapeHtml(item.tanggal)}
                                </div>
                            </td>

                            <td>
                                <div class="history-time">
                                    ${escapeHtml(item.jam)}
                                </div>
                            </td>

                            <td>${escapeHtml(item.proyek)}</td>

                            <td>
                                <span class="status-badge ${badgeClass}">
                                    ${escapeHtml(item.status)}
                                </span>
                            </td>
                        </tr>
                    `;
                });

                historyContent.innerHTML = `
                    <div class="table-responsive">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>TANGGAL</th>
                                    <th>JAM</th>
                                    <th>PROYEK</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>
                            <tbody>${rows}</tbody>
                        </table>
                    </div>
                `;

                historyPagination.style.display =
                    lastPage > 1 ? 'flex' : 'none';

                document.getElementById('pageInfo').textContent =
                    'Halaman ' + currentPage + ' dari ' + lastPage;

                document.getElementById('prevPage').disabled =
                    currentPage <= 1;

                document.getElementById('nextPage').disabled =
                    currentPage >= lastPage;

            } catch (error) {
                if (error.name === 'AbortError') return;

                historyContent.innerHTML = `
                    <div class="alert alert-warning">
                        Riwayat gagal dimuat.
                        <button type="button" id="retryHistory"
                            style="border:0;background:none;color:#1857a4;font-weight:700;cursor:pointer;">
                            Coba lagi
                        </button>
                    </div>
                `;

                document.getElementById('retryHistory').addEventListener(
                    'click',
                    function() {
                        loadHistory(tukangSelect.value, currentPage);
                    }
                );
            }
        }

        // PAGINATION
        document.getElementById('prevPage').addEventListener('click', function() {
            if (currentPage > 1) {
                loadHistory(tukangSelect.value, currentPage - 1);
            }
        });

        document.getElementById('nextPage').addEventListener('click', function() {
            if (currentPage < lastPage) {
                loadHistory(tukangSelect.value, currentPage + 1);
            }
        });

        // PILIH TUKANG
        tukangSelect.addEventListener('change', function() {
            const selected =
                tukangSelect.options[tukangSelect.selectedIndex];

            namaProyek.textContent =
                selected && selected.dataset.proyek ?
                selected.dataset.proyek :
                'Proyek belum ditentukan';

            resetLokasi();

            if (tukangSelect.value) {
                loadHistory(tukangSelect.value);
            } else {
                if (historyRequest) {
                    historyRequest.abort();
                }

                historySection.style.display = 'none';
            }
        });

        // AMBIL GPS
        btnLokasi.addEventListener('click', function() {

            if (!tukangSelect.value) {
                alert('Silakan pilih nama tukang terlebih dahulu.');
                return;
            }

            if (!navigator.geolocation) {
                alert('Browser Anda tidak mendukung fitur GPS.');
                return;
            }

            sedangMengambilLokasi = true;
            lokasiDiambil = false;

            latitudeInput.value = '';
            longitudeInput.value = '';

            btnAbsen.disabled = true;
            btnLokasi.disabled = true;

            setLocationState(
                'loading',
                'Sedang mengambil lokasi...',
                'Mohon tunggu, perangkat sedang mencari posisi GPS.',
                'fa-spinner fa-spin'
            );

            btnLokasi.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> MENCARI LOKASI...';

            navigator.geolocation.getCurrentPosition(

                function(position) {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;

                    latitudeInput.value = latitude;
                    longitudeInput.value = longitude;

                    latitudeText.textContent = latitude.toFixed(7);
                    longitudeText.textContent = longitude.toFixed(7);

                    coordinateInfo.style.display = 'block';

                    lokasiDiambil = true;
                    sedangMengambilLokasi = false;

                    btnAbsen.disabled = false;
                    btnLokasi.disabled = false;

                    setLocationState(
                        'success',
                        'Lokasi berhasil diperoleh',
                        'GPS berhasil diambil. Lokasi akan diverifikasi oleh sistem.',
                        'fa-check-circle'
                    );

                    btnLokasi.innerHTML =
                        '<i class="fas fa-sync-alt"></i> AMBIL ULANG LOKASI';
                },

                function(error) {
                    sedangMengambilLokasi = false;
                    lokasiDiambil = false;

                    btnAbsen.disabled = true;
                    btnLokasi.disabled = false;

                    let message = 'Gagal mengambil lokasi GPS.';

                    if (error.code === 1) {
                        message = 'Izin lokasi ditolak. Izinkan akses lokasi pada browser.';
                    } else if (error.code === 2) {
                        message = 'Lokasi tidak tersedia. Periksa GPS perangkat.';
                    } else if (error.code === 3) {
                        message = 'Waktu pengambilan lokasi habis. Silakan coba kembali.';
                    }

                    setLocationState(
                        'error',
                        'Gagal mengambil lokasi',
                        message,
                        'fa-exclamation-circle'
                    );

                    btnLokasi.innerHTML =
                        '<i class="fas fa-redo"></i> COBA LAGI';
                },

                {
                    enableHighAccuracy: true,
                    timeout: 20000,
                    maximumAge: 0
                }
            );
        });

        // KIRIM ABSENSI
        form.addEventListener('submit', function(event) {

            if (
                sedangMengambilLokasi ||
                !lokasiDiambil ||
                !latitudeInput.value ||
                !longitudeInput.value
            ) {
                event.preventDefault();

                alert('Silakan ambil lokasi GPS terlebih dahulu.');
                return;
            }

            btnAbsen.disabled = true;

            btnAbsen.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> MEMPROSES ABSENSI...';
        });

        // INISIALISASI
        tukangSelect.dispatchEvent(new Event('change'));

    });
</script>
