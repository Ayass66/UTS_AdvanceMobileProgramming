<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $query = Role::query();

        // search
        if (request('search')) {

            $query->where('name', 'like', '%' . request('search') . '%');
        }

        $roles = $query->latest()->get();

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
        ]);

        Role::create([
            'name' => $request->name,
            'guard_name' => 'web',
        ]);

        return redirect('/roles')
            ->with('success', 'Role berhasil ditambahkan');
    }
    public function edit($id)
{
    $role = Role::findOrFail($id);

    return view('roles.edit', compact('role'));
}

public function update(Request $request, $id)
{
    $role = Role::findOrFail($id);

    $request->validate([
        'name' => 'required|unique:roles,name,' . $id,
    ]);

    $role->update([
        'name' => $request->name,
    ]);

    return redirect('/roles')
        ->with('success', 'Role berhasil diupdate');
}

public function destroy($id)
{
    $role = Role::findOrFail($id);

    // cek apakah role dipakai user
    $dipakai = User::where('role', $role->name)->count();

    if ($dipakai > 0) {

        return redirect('/roles')
            ->with('error', 'Role masih digunakan user');
    }

    $role->delete();

    return redirect('/roles')
        ->with('success', 'Role berhasil dihapus');
}
}