@php
    $layout = auth()->user()->role == 'admin'
        ? 'layouts.app'
        : 'layouts.petugas';
@endphp

@extends($layout)

@section('content')

<h4 class="mb-3">Data Lansia</h4>

<!-- MAP -->
<div class="card mb-3">
    <div class="card-body">

        <div id="map"
             style="height:300px;"
             data-lansias='@json($lansias)'>
        </div>

    </div>
</div>

<!-- TOOLBAR -->
<div class="d-flex justify-content-between mb-2 flex-wrap gap-2">

    <div>
        <form method="GET" action="/lansia" class="d-flex gap-2">

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari nama / NIK"
                value="{{ request('search') }}"
            >

            <select name="status" class="form-control">

                <option value="">Semua Status</option>

                <option value="DIKONFIRMASI"
                    {{ request('status') == 'DIKONFIRMASI' ? 'selected' : '' }}>
                    Dikonfirmasi
                </option>

                <option value="MENUNGGU"
                    {{ request('status') == 'MENUNGGU' ? 'selected' : '' }}>
                    Menunggu
                </option>

                <option value="DITOLAK"
                    {{ request('status') == 'DITOLAK' ? 'selected' : '' }}>
                    Ditolak
                </option>

                <option value="MENINGGAL"
                    {{ request('status') == 'MENINGGAL' ? 'selected' : '' }}>
                    Meninggal
                </option>

            </select>

            <button type="submit" class="btn btn-secondary">
                Filter
            </button>

        </form>
    </div>

    <div>
        <button type="button" class="btn btn-primary">
            Import
        </button>

        <a href="/lansia/export" class="btn btn-success">
            Export
        </a>
    </div>

</div>

<!-- BUTTON TAMBAH -->
<a href="/lansia/create" class="btn btn-primary mb-2">
    + Tambah Data
</a>

<!-- TABLE -->
<div class="card">
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Tgl Lahir</th>
                        <th>Umur</th>
                        <th>Koordinat</th>
                        <th>Tgl Pendataan</th>
                        <th>Pendata</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($lansias as $l)

                    <tr>

                        <td>{{ $l->nama }}</td>

                        <td>{{ $l->nik }}</td>

                        <td>{{ $l->tanggal_lahir }}</td>

                        <td>{{ $l->umur }} th</td>

                        <td>
                            @if($l->latitude && $l->longitude)
                                <span class="badge bg-success">Ada</span>
                            @else
                                <span class="badge bg-secondary">Kosong</span>
                            @endif
                        </td>

                        <td>
                            {{ $l->created_at ? $l->created_at->format('d-m-Y') : '-' }}
                        </td>

                        <td>
                            {{ $l->user->name ?? 'Admin' }}
                        </td>

                        <td>

                            @php
                                $badge = 'secondary';

                                if ($l->status == 'DIKONFIRMASI') {
                                    $badge = 'success';
                                } elseif ($l->status == 'MENUNGGU') {
                                    $badge = 'primary';
                                } elseif ($l->status == 'DITOLAK') {
                                    $badge = 'danger';
                                } elseif ($l->status == 'MENINGGAL') {
                                    $badge = 'warning';
                                }
                            @endphp

                            <span class="badge bg-{{ $badge }}">
                                {{ $l->status ?? '-' }}
                            </span>

                        </td>

                        <td>

                            <a href="/lansia/edit/{{ $l->uuid }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="/lansia/delete/{{ $l->uuid }}"
                                  method="POST"
                                  style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus data?')">

                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="text-center">
                            Belum ada data
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>

<!-- LEAFLET -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    var mapElement = document.getElementById('map');

    if (!mapElement) return;

    var map = L.map(mapElement).setView([-6.2, 106.8], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    var lansias = JSON.parse(mapElement.dataset.lansias || "[]");

    lansias.forEach(function(l) {

        if (l.latitude && l.longitude) {

            L.marker([
                parseFloat(l.latitude),
                parseFloat(l.longitude)
            ])
            .addTo(map)
            .bindPopup(l.nama ?? 'Tanpa Nama');

        }

    });

});
</script>

@endsection