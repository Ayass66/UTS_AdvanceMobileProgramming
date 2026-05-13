@php
    $layout = auth()->user()->role == 'admin'
        ? 'layouts.app'
        : 'layouts.petugas';
@endphp

@extends($layout)

@section('content')

<h3 class="mb-4">Dashboard</h3>

<div class="row">

    <!-- DIKONFIRMASI -->
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3 shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6>Dikonfirmasi</h6>
                    <h3>{{ $dikonfirmasi }}</h3>
                </div>
                <div>
                    <i class="bi bi-check-circle-fill" style="font-size: 40px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- MENUNGGU -->
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3 shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6>Menunggu Konfirmasi</h6>
                    <h3>{{ $menunggu }}</h3>
                </div>
                <div>
                    <i class="bi bi-hourglass-split" style="font-size: 40px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- DITOLAK -->
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3 shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6>Ditolak</h6>
                    <h3>{{ $ditolak }}</h3>
                </div>
                <div>
                    <i class="bi bi-x-circle-fill" style="font-size: 40px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- MENINGGAL -->
    <div class="col-md-3">
        <div class="card text-dark bg-warning mb-3 shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6>Meninggal</h6>
                    <h3>{{ $meninggal }}</h3>
                </div>
                <div>
                    <i class="bi bi-heart-pulse-fill" style="font-size: 40px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="card mt-4">
    <div class="card-body">
        <h5>Peta Lokasi Lansia</h5>
        <div id="map" style="height: 400px;"></div>
    </div>
</div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {

    var map = L.map('map').setView([-6.2, 106.8], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // refresh ukuran map
    setTimeout(() => {
        map.invalidateSize();
    }, 200);

});
</script>

@endsection