// ==========================================================
// RIMBA - JavaScript Sederhana
// File: script.js
// Penanganan interaktivitas peta Leaflet dan utilitas halaman
// ==========================================================

document.addEventListener('DOMContentLoaded', function () {
    // ------------------------------------------------------
    // 1. Inisialisasi Peta Leaflet jika elemen #map ditemukan
    // ------------------------------------------------------
    const mapElement = document.getElementById('map');
    
    if (mapElement && typeof L !== 'undefined') {
        // Koordinat tengah Indonesia
        const indonesiaCenter = [-0.7893, 113.9213];
        const defaultZoom = 5;

        // Inisialisasi peta dengan batas zoom yang wajar
        const map = L.map('map', {
            center: indonesiaCenter,
            zoom: defaultZoom,
            minZoom: 4,
            maxZoom: 12,
            scrollWheelZoom: true
        });

        // Layer peta OpenStreetMap yang bersih dan stabil
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> kontributor | RIMBA',
            maxZoom: 18
        }).addTo(map);

        // Fungsi penentuan warna marker berdasarkan tingkat bahaya
        function getMarkerColor(tingkat) {
            const status = (tingkat || '').toLowerCase();
            if (status.includes('sangat tinggi')) {
                return '#dc2626'; // Merah
            } else if (status.includes('tinggi')) {
                return '#ea580c'; // Orange
            } else if (status.includes('sedang')) {
                return '#d97706'; // Kuning / Amber
            } else {
                return '#2d6a4f'; // Hijau (Rendah)
            }
        }

        // Ambil data hotspot yang disuntikkan dari PHP (variabel global window.hotspotData)
        if (window.hotspotData && Array.isArray(window.hotspotData)) {
            const markers = [];

            window.hotspotData.forEach(function (item) {
                const lat = parseFloat(item.latitude);
                const lng = parseFloat(item.longitude);

                if (!isNaN(lat) && !isNaN(lng)) {
                    const color = getMarkerColor(item.tingkat_bahaya);

                    // Buat custom circle marker elegan
                    const circleMarker = L.circleMarker([lat, lng], {
                        radius: 8,
                        fillColor: color,
                        color: '#ffffff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.85
                    });

                    // Format badge warna popup
                    let badgeClass = 'badge-rendah';
                    const bahayaLower = (item.tingkat_bahaya || '').toLowerCase();
                    if (bahayaLower.includes('sangat tinggi')) badgeClass = 'badge-sangat-tinggi';
                    else if (bahayaLower.includes('tinggi')) badgeClass = 'badge-tinggi';
                    else if (bahayaLower.includes('sedang')) badgeClass = 'badge-sedang';

                    // Konten popup interaktif
                    const popupContent = `
                        <div style="font-family: inherit; font-size: 0.9rem; min-width: 180px;">
                            <div style="font-size: 0.75rem; text-transform: uppercase; color: #6c757d; font-weight: 700; margin-bottom: 2px;">
                                Hotspot Terdeteksi
                            </div>
                            <h6 style="margin: 0 0 4px; font-weight: 800; color: #1b4332;">${escapeHtml(item.lokasi)}</h6>
                            <div style="font-size: 0.82rem; color: #495057; margin-bottom: 6px;">
                                Provinsi: <strong>${escapeHtml(item.provinsi)}</strong>
                            </div>
                            <div style="font-size: 0.8rem; color: #6c757d; margin-bottom: 8px;">
                                Tanggal: ${escapeHtml(item.tanggal)}
                            </div>
                            <div>
                                <span class="badge-bahaya ${badgeClass}">Status: ${escapeHtml(item.tingkat_bahaya)}</span>
                            </div>
                        </div>
                    `;

                    circleMarker.bindPopup(popupContent);
                    circleMarker.addTo(map);
                    markers.push(circleMarker);
                }
            });

            // Fokuskan peta agar seluruh marker terlihat jika ada data
            if (markers.length > 0) {
                const group = new L.featureGroup(markers);
                map.fitBounds(group.getBounds().pad(0.1));
            }
        }
    }

    // ------------------------------------------------------
    // 2. Default tanggal hari ini untuk input formulir jika kosong
    // ------------------------------------------------------
    const inputTanggal = document.getElementById('inputTanggal');
    if (inputTanggal && !inputTanggal.value) {
        const today = new Date().toISOString().split('T')[0];
        inputTanggal.value = today;
    }

    // ------------------------------------------------------
    // 3. Helper sanitasi string untuk pencegahan XSS di JS
    // ------------------------------------------------------
    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, function (m) { return map[m]; });
    }
});
