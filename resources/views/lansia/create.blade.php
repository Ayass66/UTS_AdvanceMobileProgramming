@extends('layouts.app')

@section('content')

<h4>Tambah Lansia</h4>

<form action="/lansia/store" method="POST">
@csrf

<input name="nama" class="form-control mb-2" placeholder="Nama">
<input name="nik" class="form-control mb-2" placeholder="NIK">
<input type="date" name="tanggal_lahir" class="form-control mb-2">
<input name="umur" class="form-control mb-2" placeholder="Umur">
<input name="alamat" class="form-control mb-2" placeholder="Alamat">

<input name="latitude" class="form-control mb-2" placeholder="Latitude">
<input name="longitude" class="form-control mb-2" placeholder="Longitude">

<select name="status" class="form-control mb-2">
    <option value="DIKONFIRMASI">Dikonfirmasi</option>
    <option value="MENUNGGU">Menunggu Konfirmasi</option>
    <option value="DITOLAK">Ditolak</option>
    <option value="MENINGGAL">Meninggal</option>
</select>

<button class="btn btn-success">Simpan</button>

</form>

@endsection