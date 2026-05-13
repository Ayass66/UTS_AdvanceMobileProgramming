@extends('layouts.app')

@section('content')

<h4 class="mb-3">Edit Peran</h4>

<div class="card">

    <div class="card-body">

        <form action="/roles/update/{{ $role->id }}"
              method="POST">

            @csrf

            <div class="mb-3">

                <label>Nama Peran</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ $role->name }}"
                       required>

            </div>

            <button class="btn btn-success">
                Update
            </button>

            <a href="/roles"
               class="btn btn-secondary">

                Kembali
            </a>

        </form>

    </div>

</div>

@endsection