<?php $__env->startSection('title', 'Tracking Pengiriman - RekaTrack'); ?>
<?php ($pageName = 'Tracking Pengiriman'); ?>

<?php $__env->startSection('content'); ?>
    <!-- === Statistik: Sesuai Gaya Kaiadmin === -->
    <div class="row">
        <div class="col-sm-6 col-md-6 col-lg-6">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-info bubble-shadow-small">
                                <i class="fas fa-shipping-fast"></i>
                            </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                            <div class="numbers">
                                <p class="card-category">Sedang Dikirim</p>
                                <h4 class="card-title"><?php echo e($totalActive); ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-6 col-lg-6">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-success bubble-shadow-small">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                            <div class="numbers">
                                <p class="card-category">Terkirim</p>
                                <h4 class="card-title"><?php echo e($totalDelivered); ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- === Pencarian Manual === -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Cari Pengiriman</h4>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input
                                    type="text"
                                    id="search"
                                    class="form-control"
                                    placeholder="Cari berdasarkan Nomor Surat Jalan..."
                                />
                                <button onclick="searchTracking()" class="btn btn-primary">
                                    <i class="fas fa-search me-1"></i> Cari
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- === Pengiriman Aktif === -->
    <?php if($activeShippings->isNotEmpty()): ?>
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Pengiriman Aktif</h4>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nomor SJN</th>
                                        <th>Kepada</th>
                                        <th>Proyek</th>
                                        <th>Tanggal</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $activeShippings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipping): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr style="cursor: pointer;" onclick="loadTracking('<?php echo e($shipping->no_travel_document); ?>')">
                                            <td class="text-primary fw-bold"><?php echo e($shipping->no_travel_document); ?></td>
                                            <td>
                                                <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                                <?php echo e($shipping->send_to ?: '-'); ?>

                                            </td>
                                            <td><?php echo e($shipping->project ?: '-'); ?></td>
                                            <td>
                                                <?php if($shipping->date_no_travel_document): ?>
                                                    <?php echo e(\Carbon\Carbon::parse($shipping->date_no_travel_document)->format('d/m/Y')); ?>

                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-info">Sedang dikirim</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- === Pengiriman Terkirim === -->
    <?php if($deliveredShippings->isNotEmpty()): ?>
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Pengiriman Terkirim</h4>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nomor SJN</th>
                                        <th>Kepada</th>
                                        <th>Proyek</th>
                                        <th>Tanggal</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $deliveredShippings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipping): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr style="cursor: pointer;" onclick="loadTracking('<?php echo e($shipping->no_travel_document); ?>')">
                                            <td class="text-primary fw-bold"><?php echo e($shipping->no_travel_document); ?></td>
                                            <td>
                                                <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                                <?php echo e($shipping->send_to ?: '-'); ?>

                                            </td>
                                            <td><?php echo e($shipping->project ?: '-'); ?></td>
                                            <td>
                                                <?php if($shipping->date_no_travel_document): ?>
                                                    <?php echo e(\Carbon\Carbon::parse($shipping->date_no_travel_document)->format('d/m/Y')); ?>

                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-success">Terkirim</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- === Peta === -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body p-0" style="height: 700px; position: relative;">
                    <div id="map" class="w-100 h-100"></div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map { height: 100%; width: 100%; border-radius: 0.5rem; }
        .geocode-popup {
            min-width: 200px;
            text-align: center;
            padding: 8px !important;
        }
        table tr:hover {
            background-color: #f8f9fa !important;
        }
    </style>
<?php $__env->stopPush(); ?>


<?php $__env->startPush('scripts'); ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Inisialisasi peta
        const map = L.map("map").setView([-2.5489, 118.0132], 5);
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        function loadTracking(sjn) {
            fetch(`<?php echo e(route('tracking.search')); ?>?no_travel_document=${encodeURIComponent(sjn)}`)
                .then(res => res.json())
                .then(async data => {
                    if (!data.success || !data.locations?.length) {
                        showAlert('error', data.message || 'Tidak ada data lokasi');
                        return;
                    }

                    // Sort locations by timestamp (just in case)
                    data.locations.sort((a, b) => new Date(a.timestamp) - new Date(b.timestamp));

                    const locations = data.locations;
                    const latLngs = locations.map(l => [parseFloat(l.latitude), parseFloat(l.longitude)]);

                    if (latLngs.length === 0) return;

                    // Bersihkan map
                    map.eachLayer(layer => {
                        if (!(layer instanceof L.TileLayer)) map.removeLayer(layer);
                    });

                    // Titik awal (green marker)
                    const startMarker = L.marker(latLngs[0], { icon: greenIcon() }).addTo(map);
                    showLoadingPopup(startMarker, 'Memuat lokasi awal...');
                    const startAddress = await getReverseGeocode(latLngs[0][0], latLngs[0][1]);
                    startMarker.setPopupContent(`<div class="geocode-popup"><strong>🚚 Titik Awal</strong><br><small>${startAddress}</small><br>Waktu: ${locations[0].timestamp}</div>`).openPopup();

                    // Checkpoint intermediate (jika >2 titik)
                    if (latLngs.length > 2) {
                        latLngs.slice(1, -1).forEach(async (point, i) => {
                            const checkpointMarker = L.circleMarker(point, { radius: 6, color: '#ff7800', fillOpacity: 0.8 }).addTo(map);
                            const checkpointAddress = await getReverseGeocode(point[0], point[1]);
                            checkpointMarker.bindPopup(`<div class="geocode-popup"><strong>Checkpoint ${i+1}</strong><br><small>${checkpointAddress}</small><br>Waktu: ${locations[i+1].timestamp}</div>`);
                        });
                    }

                    // Titik akhir (red marker)
                    const lastIdx = latLngs.length - 1;
                    const endMarker = L.marker(latLngs[lastIdx], { icon: redIcon() }).addTo(map);
                    showLoadingPopup(endMarker, 'Memuat lokasi akhir...');
                    const endAddress = await getReverseGeocode(latLngs[lastIdx][0], latLngs[lastIdx][1]);
                    endMarker.setPopupContent(`<div class="geocode-popup"><strong>📍 Titik Akhir</strong><br><small>${endAddress}</small><br>Waktu: ${locations[lastIdx].timestamp}</div>`).openPopup();

                    // Rute actual dari semua titik (utama, tebal biru)
                    const actualTrack = L.polyline(latLngs, {
                        color: '#1572e8',
                        weight: 5,
                        opacity: 0.9
                    }).addTo(map);

                    // Optional: Fetch rute ORS (hijau dashed, sebagai estimasi jalan raya)
                    if (latLngs.length >= 2) {
                        const start = latLngs[0];
                        const end = latLngs[lastIdx];
                        fetch('<?php echo e(route("tracking.route")); ?>', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({ start: start, end: end })
                        })
                        .then(r => r.json())
                        .then(routeData => {
                            if (routeData.features?.[0]?.geometry?.coordinates) {
                                const routeCoords = routeData.features[0].geometry.coordinates.map(c => [c[1], c[0]]);
                                L.polyline(routeCoords, {
                                    color: '#2ecc71',
                                    weight: 4,
                                    opacity: 0.7,
                                    dashArray: '5, 10'  // dashed untuk bedakan dari actual
                                }).addTo(map).bindPopup('Estimasi rute jalan raya');
                            }
                        })
                        .catch(err => {
                            console.error('ORS error:', err);
                            // No fallback needed, since actualTrack sudah ada
                        });
                    }

                    // Fit bounds ke rute actual
                    map.fitBounds(actualTrack.getBounds(), { padding: [60, 60] });
                })
                .catch(err => {
                    console.error(err);
                    showAlert('error', 'Gagal memuat tracking');
                });
        }

        // Function pendukung (tetap)
        function greenIcon() {
            return L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41]
            });
        }

        function redIcon() {
            return L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41]
            });
        }

        async function getReverseGeocode(lat, lng) {
            try {
                const response = await fetch(
                    `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1&accept-language=id`
                );
                const data = await response.json();
                return data.display_name ? (data.display_name.length > 70 ? data.display_name.substring(0, 70) + '...' : data.display_name) : "Alamat tidak ditemukan";
            } catch (error) {
                console.error("Geocode error:", error);
                return "Alamat tidak tersedia";
            }
        }

        function showLoadingPopup(marker, text = "Memuat...") {
            marker.bindPopup(`
                <div class="geocode-popup">
                    <i class="fas fa-spinner fa-spin me-1"></i> ${text}
                </div>
            `).openPopup();
        }

        function searchTracking() {
            const query = document.getElementById("search")?.value?.trim();
            if (!query) {
                showAlert('warning', 'Masukkan nomor surat jalan');
                return;
            }
            loadTracking(query);
        }

        function showAlert(type, message) {
            if (window.$.notify) {
                $.notify({ message }, { type, placement: { from: 'top', align: 'right' }, time: 4000 });
            } else {
                alert(message);
            }
        }

        document.getElementById('search')?.addEventListener('keypress', e => {
            if (e.key === 'Enter') searchTracking();
        });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\TUGAS AKHIR\CODE\rekatrack-website\resources\views/General/tracker.blade.php ENDPATH**/ ?>