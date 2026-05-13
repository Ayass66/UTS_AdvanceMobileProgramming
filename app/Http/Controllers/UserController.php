<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $query = User::query();

    // search nama/email
    if (request('search')) {

        $query->where(function ($q) {

            $q->where('name', 'like', '%' . request('search') . '%')
              ->orWhere('email', 'like', '%' . request('search') . '%');

        });
    }

    // filter role
    if (request('role')) {

        $query->where('role', request('role'));
    }

    $users = $query->latest()->get();

    return view('pengguna.index', compact('users'));
    }
    public function create()
{
    return view('pengguna.create');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:4',
        'role' => 'required'
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
    ]);

    return redirect('/pengguna')
        ->with('success', 'Pengguna berhasil ditambahkan');
}
public function edit($id)
{
    $user = User::findOrFail($id);

    return view('pengguna.edit', compact('user'));
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'role' => 'required'
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->role = $request->role;

    // kalau password diisi
    if ($request->password) {

        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect('/pengguna')
        ->with('success', 'Pengguna berhasil diupdate');
}

public function destroy($id)
{
    $user = User::findOrFail($id);

    $user->delete();

    return redirect('/pengguna')
        ->with('success', 'Pengguna berhasil dihapus');
}
}