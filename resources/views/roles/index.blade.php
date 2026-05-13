@extends('layouts.app')

@section('content')

<h4 class="mb-3">Peran dan Izin</h4>

<div class="card">

    <div class="card-body">

        <!-- TOOLBAR -->
        <div class="d-flex justify-content-between mb-3">

            <!-- FORM CARI -->
            <form action="/roles" method="GET" class="d-flex gap-2">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari role"
                       value="{{ request('search') }}"
                       style="width:200px;">

                <button class="btn btn-secondary">
                    Cari
                </button>

            </form>

            <!-- BUTTON TAMBAH -->
            <div>

                <a href="/roles/create"
                   class="btn btn-success btn-sm">

                    <i class="bi bi-plus-circle"></i>
                    Peran

                </a>

            </div>

        </div>

        <!-- TABLE -->
        <div class="table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Guard</th>
                        <th>Jumlah_User</th>
                        <th>Dibuat</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($roles as $r)

                    <tr>

                        <!-- NAMA ROLE -->
                        <td>
                            {{ $r->name }}
                        </td>

                        <!-- GUARD -->
                        <td>
                            {{ $r->guard_name }}
                        </td>

                        <!-- JUMLAH USER -->
                        <td>

                            <span class="badge bg-primary">

                                {{ \App\Models\User::where('role', $r->name)->count() }}

                            </span>

                        </td>

                        <!-- CREATED -->
                        <td>

                            {{ $r->created_at->format('d M Y') }}

                        </td>

                        <!-- AKSI -->
                        <td>

    <!-- EDIT -->
    <a href="/roles/edit/{{ $r->id }}"
       class="btn btn-warning btn-sm">

        <i class="bi bi-pencil"></i>

    </a>

    <!-- DELETE -->
    <form action="/roles/delete/{{ $r->id }}"
          method="POST"
          style="display:inline;">

        @csrf
        @method('DELETE')

        <button class="btn btn-danger btn-sm"
                onclick="return confirm('Hapus role ini?')">

            <i class="bi bi-trash"></i>

        </button>

    </form>

</td>
                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="text-center">

                            Belum ada role

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection