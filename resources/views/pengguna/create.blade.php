@extends('layouts.app')

@section('content')

<h4 class="mb-3">Tambah Pengguna</h4>

<div class="card">

    <div class="card-body">

        <form action="/pengguna/store" method="POST">

            @csrf

            <div class="mb-3">
                <label>Nama</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Email</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Role</label>

                <select name="role"
                        class="form-control"
                        required>

                    <option value="admin">
                        Admin
                    </option>

                    <option value="petugas">
                        Petugas
                    </option>

                </select>
            </div>

            <button class="btn btn-success">
                Simpan
            </button>

            <a href="/pengguna"
               class="btn btn-secondary">

                Kembali
            </a>

        </form>

    </div>

</div>

@endsection