@extends('layouts.app')

@section('content')

<h4 class="mb-3">Pengguna</h4>

<!-- CARD -->
<div class="card">

    <div class="card-body">

        <!-- TOOLBAR -->
        <div class="d-flex justify-content-between mb-3">

            <form action="/pengguna" method="GET" class="d-flex gap-2">

    <input type="text"
           name="search"
           class="form-control"
           placeholder="Cari nama / email"
           value="{{ request('search') }}"
           style="width:220px;">

    <select name="role" class="form-control">

        <option value="">Semua Role</option>

        <option value="admin"
            {{ request('role') == 'admin' ? 'selected' : '' }}>
            Admin
        </option>

        <option value="petugas"
            {{ request('role') == 'petugas' ? 'selected' : '' }}>
            Petugas
        </option>

    </select>

    <button class="btn btn-secondary">
        Filter
    </button>

</form>

            <div>

                <a href="/pengguna/create"
                   class="btn btn-success btn-sm">

                    <i class="bi bi-plus-circle"></i>
                    Pengguna
                </a>

            </div>

        </div>

        <!-- TABLE -->
        <div class="table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Dibuat</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $u)

                    <tr>

                        <td>{{ $u->name }}</td>

                        <td>{{ $u->email }}</td>

                        <td>

                            @if($u->role == 'admin')

                                <span class="badge bg-primary">
                                    admin
                                </span>

                            @elseif($u->role == 'petugas')

                                <span class="badge bg-success">
                                    petugas
                                </span>

                            @endif

                        </td>

                        <td>
                            {{ $u->created_at->format('d M Y') }}
                        </td>

                        <td>

                            <a href="/pengguna/edit/{{ $u->id }}"
   class="btn btn-warning btn-sm">

    <i class="bi bi-pencil"></i>
</a>

<form action="/pengguna/delete/{{ $u->id }}"
      method="POST"
      style="display:inline;">

    @csrf
    @method('DELETE')

    <button class="btn btn-danger btn-sm"
            onclick="return confirm('Yakin hapus pengguna?')">

        <i class="bi bi-trash"></i>
    </button>

</form>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada pengguna
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection