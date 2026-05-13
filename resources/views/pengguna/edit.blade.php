@extends('layouts.app')

@section('content')

<h4 class="mb-3">Edit Pengguna</h4>

<div class="card">

    <div class="card-body">

        <form action="/pengguna/update/{{ $user->id }}"
              method="POST">

            @csrf

            <div class="mb-3">
                <label>Nama</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ $user->name }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Email</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ $user->email }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Password Baru</label>

                <input type="password"
                       name="password"
                       class="form-control">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengubah password
                </small>
            </div>

            <div class="mb-3">
                <label>Role</label>

                <select name="role"
                        class="form-control"
                        required>

                    <option value="admin"
                        {{ $user->role == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option value="petugas"
                        {{ $user->role == 'petugas' ? 'selected' : '' }}>
                        Petugas
                    </option>

                </select>
            </div>

            <button class="btn btn-success">
                Update
            </button>

            <a href="/pengguna"
               class="btn btn-secondary">

                Kembali
            </a>

        </form>

    </div>

</div>

@endsection