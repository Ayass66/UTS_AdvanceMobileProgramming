@extends('layouts.app')

@section('content')

<h4>Edit Lansia</h4>

<form action="/lansia/update/{{ $lansia->uuid }}" method="POST">
@csrf

<input name="nama" value="{{ $lansia->nama }}" class="form-control mb-2">
<input name="nik" value="{{ $lansia->nik }}" class="form-control mb-2">
<input type="date" name="tanggal_lahir" value="{{ $lansia->tanggal_lahir }}" class="form-control mb-2">
<input name="umur" value="{{ $lansia->umur }}" class="form-control mb-2">
<input name="alamat" value="{{ $lansia->alamat }}" class="form-control mb-2">

<input name="latitude" value="{{ $lansia->latitude }}" class="form-control mb-2">
<input name="longitude" value="{{ $lansia->longitude }}" class="form-control mb-2">

<select name="status" class="form-control mb-2">
    <option {{ $lansia->status=='DIKONFIRMASI'?'selected':'' }}>DIKONFIRMASI</option>
    <option {{ $lansia->status=='MENUNGGU'?'selected':'' }}>MENUNGGU</option>
    <option {{ $lansia->status=='DITOLAK'?'selected':'' }}>DITOLAK</option>
    <option {{ $lansia->status=='MENINGGAL'?'selected':'' }}>MENINGGAL</option>
</select>

<button class="btn btn-warning">Update</button>

</form>

@endsection