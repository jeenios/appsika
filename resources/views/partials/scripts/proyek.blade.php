<script>
    document.addEventListener('DOMContentLoaded', function() {

        // ELEMENT

        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');

        const btnLokasi = document.getElementById('btnLokasi');
        const btnResetPeta = document.getElementById('btnResetPeta');
        const btnCariLokasi = document.getElementById('btnCariLokasi');

        const searchInput = document.getElementById('searchLokasi');
        const hasilPencarian = document.getElementById('hasilPencarian');

        const locationCard = document.getElementById('locationCard');
        const locationIcon = document.getElementById('locationIcon');
        const locationTitle = document.getElementById('locationTitle');
        const statusLokasi = document.getElementById('statusLokasi');
        const locationCoordinate = document.getElementById('locationCoordinate');

        const latitudeText = document.getElementById('latitudeText');
        const longitudeText = document.getElementById('longitudeText');

        const form = document.getElementById('formProyek');

        // Pastikan semua element tersedia
        if (
            !latitudeInput ||
            !longitudeInput ||
            !btnLokasi ||
            !btnResetPeta ||
            !btnCariLokasi ||
            !searchInput ||
            !hasilPencarian ||
            !locationCard ||
            !locationIcon ||
            !locationTitle ||
            !statusLokasi ||
            !locationCoordinate ||
            !latitudeText ||
            !longitudeText ||
            !form
        ) {
            console.warn('Element lokasi proyek tidak ditemukan.');
            return;
        }

        if (!window.L) {
            alert('Library peta Leaflet gagal dimuat. Periksa koneksi internet.');
            return;
        }

        // KONFIGURASI

        const defaultLat = -6.2088;
        const defaultLng = 106.8456;

        let marker = null;
        let searchController = null;

        // VALIDASI KOORDINAT

        function koordinatValid(lat, lng) {

            return (
                Number.isFinite(lat) &&
                Number.isFinite(lng) &&
                lat >= -90 &&
                lat <= 90 &&
                lng >= -180 &&
                lng <= 180
            );

        }

        // LOAD LOKASI LAMA

        const savedLat = parseFloat(latitudeInput.value);
        const savedLng = parseFloat(longitudeInput.value);

        const hasSavedLocation = koordinatValid(savedLat, savedLng);

        const initialLat = hasSavedLocation ? savedLat : defaultLat;
        const initialLng = hasSavedLocation ? savedLng : defaultLng;

        // INISIALISASI PETA

        const map = L.map('mapProyek', {
            zoomControl: true
        }).setView(
            [initialLat, initialLng],
            hasSavedLocation ? 17 : 12
        );

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        // STATUS LOKASI

        function setLocationState(state, title, message, icon) {

            locationCard.className = 'location-card';

            if (state) {
                locationCard.classList.add(state);
            }

            locationTitle.textContent = title;
            statusLokasi.textContent = message;

            locationIcon.innerHTML =
                '<i class="fas ' + icon + '"></i>';

        }

        // SET LOKASI

        function setLokasi(lat, lng, sumber) {

            lat = Number(lat);
            lng = Number(lng);

            if (!koordinatValid(lat, lng)) {
                return;
            }

            latitudeInput.value = lat.toFixed(7);
            longitudeInput.value = lng.toFixed(7);

            latitudeText.textContent = lat.toFixed(7);
            longitudeText.textContent = lng.toFixed(7);

            locationCoordinate.style.display = 'flex';

            // Buat marker jika belum tersedia
            if (!marker) {

                marker = L.marker([lat, lng], {
                    draggable: true
                }).addTo(map);

                // Event geser marker
                marker.on('dragend', function(event) {

                    const position = event.target.getLatLng();

                    setLokasi(
                        position.lat,
                        position.lng,
                        'manual'
                    );

                });

            } else {

                marker.setLatLng([lat, lng]);

            }

            marker.bindPopup('Lokasi Proyek').openPopup();

            setLocationState(
                'success',
                'Lokasi Berhasil Dipilih',
                sumber === 'gps' ?
                'Lokasi berhasil diambil melalui GPS perangkat.' :
                'Lokasi proyek berhasil ditentukan. Anda dapat menggeser marker.',
                'fa-check-circle'
            );

        }

        // TAMPILKAN LOKASI AWAL

        if (hasSavedLocation) {

            setLokasi(savedLat, savedLng, 'manual');

        } else {

            setLocationState(
                '',
                'Lokasi Belum Dipilih',
                'Silakan cari lokasi, klik peta, atau gunakan GPS.',
                'fa-map-marker-alt'
            );

        }

        // KLIK PETA

        map.on('click', function(event) {

            setLokasi(
                event.latlng.lat,
                event.latlng.lng,
                'manual'
            );

        });

        // FORMAT ALAMAT

        function buatAlamat(item) {

            if (item.display_name) {
                return item.display_name;
            }

            const p = item.properties || {};

            const bagian = [
                p.name,
                p.street,
                p.suburb,
                p.district,
                p.city,
                p.county,
                p.state,
                p.country
            ].filter(Boolean);

            return [...new Set(bagian)].join(', ') || 'Lokasi ditemukan';

        }

        // TAMPILKAN HASIL PENCARIAN

        function tampilkanHasil(data, sumber) {

            hasilPencarian.innerHTML = '';

            if (!data.length) {

                hasilPencarian.innerHTML =
                    '<div class="alert alert-warning">' +
                    'Lokasi tidak ditemukan. Coba gunakan nama kecamatan, desa, jalan, atau kota.' +
                    '</div>';

                return;
            }

            data.forEach(function(item) {

                let lat;
                let lng;

                if (sumber === 'nominatim') {

                    lat = Number(item.lat);
                    lng = Number(item.lon);

                } else {

                    if (!item.geometry || !item.geometry.coordinates) {
                        return;
                    }

                    lng = Number(item.geometry.coordinates[0]);
                    lat = Number(item.geometry.coordinates[1]);

                }

                if (!koordinatValid(lat, lng)) {
                    return;
                }

                const alamat = buatAlamat(item);

                const result = document.createElement('div');
                result.className = 'search-result';

                const icon = document.createElement('i');
                icon.className = 'fas fa-map-marker-alt';

                const title = document.createElement('span');
                title.textContent = alamat;

                result.appendChild(icon);
                result.appendChild(title);

                // Pilih hasil pencarian
                result.addEventListener('click', function() {

                    setLokasi(lat, lng, 'manual');

                    map.setView([lat, lng], 18);

                    searchInput.value = alamat;

                    hasilPencarian.innerHTML =
                        '<div class="alert alert-success py-2">' +
                        '<i class="fas fa-check-circle"></i> Lokasi berhasil dipilih.' +
                        '</div>';

                });

                hasilPencarian.appendChild(result);

            });

            if (!hasilPencarian.children.length) {

                hasilPencarian.innerHTML =
                    '<div class="alert alert-warning">' +
                    'Tidak ada koordinat lokasi yang valid.' +
                    '</div>';

            }

        }

        // API NOMINATIM

        async function cariNominatim(keyword, signal) {

            const params = new URLSearchParams({
                q: keyword,
                format: 'jsonv2',
                limit: '8',
                countrycodes: 'id',
                addressdetails: '1',
                'accept-language': 'id'
            });

            const response = await fetch(
                'https://nominatim.openstreetmap.org/search?' + params.toString(), {
                    method: 'GET',
                    signal: signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Nominatim HTTP ' + response.status);
            }

            return await response.json();

        }

        // API ALTERNATIF PHOTON

        async function cariPhoton(keyword, signal) {

            const params = new URLSearchParams({
                q: keyword,
                limit: '8',
                lang: 'en'
            });

            const response = await fetch(
                'https://photon.komoot.io/api/?' + params.toString(), {
                    method: 'GET',
                    signal: signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Photon HTTP ' + response.status);
            }

            const data = await response.json();

            return data.features || [];

        }

        // PENCARIAN LOKASI UTAMA

        async function cariLokasi() {

            const keyword = searchInput.value.trim();

            if (!keyword) {

                hasilPencarian.innerHTML =
                    '<div class="alert alert-warning">' +
                    'Masukkan nama lokasi terlebih dahulu.' +
                    '</div>';

                return;

            }

            // Batalkan pencarian sebelumnya
            if (searchController) {
                searchController.abort();
            }

            searchController = new AbortController();

            const signal = searchController.signal;

            btnCariLokasi.disabled = true;

            btnCariLokasi.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> MENCARI...';

            hasilPencarian.innerHTML =
                '<div class="text-muted">' +
                '<i class="fas fa-spinner fa-spin"></i> Sedang mencari lokasi...' +
                '</div>';

            try {

                let hasil = [];
                let sumber = 'nominatim';

                const query = /indonesia/i.test(keyword) ?
                    keyword :
                    keyword + ', Indonesia';

                // Coba Nominatim terlebih dahulu
                try {

                    hasil = await cariNominatim(query, signal);

                } catch (error) {

                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.warn('Nominatim gagal:', error);

                }

                // Gunakan Photon jika hasil Nominatim kosong
                if (!hasil || hasil.length === 0) {

                    sumber = 'photon';

                    hasil = await cariPhoton(query, signal);

                }

                tampilkanHasil(hasil, sumber);

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Pencarian lokasi:', error);

                hasilPencarian.innerHTML =
                    '<div class="alert alert-danger">' +
                    '<strong>Pencarian lokasi gagal!</strong><br>' +
                    'Tidak dapat menghubungi layanan pencarian. Periksa koneksi internet atau coba beberapa saat lagi.' +
                    '</div>';

            } finally {

                // Jangan mengubah tombol jika pencarian sudah digantikan
                if (searchController && searchController.signal === signal) {

                    searchController = null;

                    btnCariLokasi.disabled = false;

                    btnCariLokasi.innerHTML =
                        '<i class="fas fa-search"></i> CARI LOKASI';

                }

            }

        }

        // EVENT PENCARIAN

        btnCariLokasi.addEventListener('click', cariLokasi);

        searchInput.addEventListener('keydown', function(event) {

            if (event.key === 'Enter') {

                event.preventDefault();

                cariLokasi();

            }

        });

        // AMBIL LOKASI GPS

        btnLokasi.addEventListener('click', function() {

            if (!navigator.geolocation) {

                setLocationState(
                    'error',
                    'GPS Tidak Didukung',
                    'Browser tidak mendukung fitur lokasi.',
                    'fa-exclamation-circle'
                );

                return;

            }

            btnLokasi.disabled = true;

            btnLokasi.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> MENCARI LOKASI...';

            setLocationState(
                'loading',
                'Mencari Lokasi...',
                'Mohon tunggu, perangkat sedang menentukan posisi.',
                'fa-location-arrow'
            );

            navigator.geolocation.getCurrentPosition(

                function(position) {

                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    setLokasi(lat, lng, 'gps');

                    map.setView([lat, lng], 18);

                    btnLokasi.disabled = false;

                    btnLokasi.innerHTML =
                        '<i class="fas fa-sync-alt"></i> AMBIL ULANG GPS';

                },

                function(error) {

                    let pesan = 'Gagal mengambil lokasi.';

                    if (error.code === 1) {
                        pesan = 'Izin lokasi ditolak. Izinkan akses lokasi melalui browser.';
                    } else if (error.code === 2) {
                        pesan = 'Lokasi tidak tersedia. Periksa GPS perangkat.';
                    } else if (error.code === 3) {
                        pesan = 'Waktu pengambilan lokasi habis. Silakan coba lagi.';
                    }

                    setLocationState(
                        'error',
                        'Gagal Mengambil Lokasi',
                        pesan,
                        'fa-exclamation-circle'
                    );

                    btnLokasi.disabled = false;

                    btnLokasi.innerHTML =
                        '<i class="fas fa-sync-alt"></i> COBA LAGI';

                },

                {
                    enableHighAccuracy: true,
                    timeout: 20000,
                    maximumAge: 0
                }

            );

        });

        // RESET LOKASI

        btnResetPeta.addEventListener('click', function() {

            // Batalkan pencarian aktif
            if (searchController) {
                searchController.abort();
                searchController = null;
            }

            latitudeInput.value = '';
            longitudeInput.value = '';

            if (marker) {

                map.removeLayer(marker);

                marker = null;

            }

            searchInput.value = '';
            hasilPencarian.innerHTML = '';

            locationCoordinate.style.display = 'none';

            setLocationState(
                '',
                'Lokasi Belum Dipilih',
                'Silakan cari lokasi, klik peta, atau gunakan GPS.',
                'fa-map-marker-alt'
            );

            btnLokasi.disabled = false;

            btnLokasi.innerHTML =
                '<i class="fas fa-location-arrow"></i> AMBIL LOKASI GPS';

            btnCariLokasi.disabled = false;

            btnCariLokasi.innerHTML =
                '<i class="fas fa-search"></i> CARI LOKASI';

            map.setView([defaultLat, defaultLng], 12);

        });

        // VALIDASI FORM

        form.addEventListener('submit', function(event) {

            if (!latitudeInput.value || !longitudeInput.value) {

                event.preventDefault();

                setLocationState(
                    'error',
                    'Lokasi Belum Dipilih',
                    'Silakan cari lokasi atau tentukan titik lokasi proyek terlebih dahulu.',
                    'fa-exclamation-circle'
                );

                locationCard.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

            }

        });

        // INVALIDATE SIZE

        setTimeout(function() {
            map.invalidateSize();
        }, 500);

        window.addEventListener('resize', function() {
            map.invalidateSize();
        });

    });
</script>
