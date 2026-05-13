<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LansiaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Middleware\AuthMiddleware;
use App\Models\Lansia;
// use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

//
// ROOT
//
Route::get('/', function () {
    return redirect('/login');
});

//
// LOGIN
//
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate']);

});

//
// SEMUA ROUTE YANG HARUS LOGIN
//
Route::middleware(AuthMiddleware::class)->group(function () {

    //
    // LOGOUT
    //
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    //
    // DASHBOARD (ADMIN)
    //
    Route::get('/dashboard', function () {


        $dikonfirmasi = Lansia::where('status', 'DIKONFIRMASI')->count();

        $menunggu = Lansia::where('status', 'MENUNGGU')->count();

        $ditolak = Lansia::where('status', 'DITOLAK')->count();

        $meninggal = Lansia::where('status', 'MENINGGAL')->count();

        return view('dashboard', compact(
            'dikonfirmasi',
            'menunggu',
            'ditolak',
            'meninggal'
        ));

    });

    //
// PENGGUNA
//
Route::get('/pengguna', [UserController::class, 'index']);
Route::get('/pengguna/create', [UserController::class, 'create']);
Route::post('/pengguna/store', [UserController::class, 'store']);
Route::get('/pengguna/edit/{id}', [UserController::class, 'edit']);

Route::post('/pengguna/update/{id}', [UserController::class, 'update']);

Route::delete('/pengguna/delete/{id}', [UserController::class, 'destroy']);
    //
    // LANSIA
    //
    Route::get('/lansia', [LansiaController::class, 'index']);

    Route::get('/lansia/create', [LansiaController::class, 'create']);

    Route::post('/lansia/store', [LansiaController::class, 'store']);

    Route::get('/lansia/edit/{uuid}', [LansiaController::class, 'edit']);

    Route::post('/lansia/update/{uuid}', [LansiaController::class, 'update']);

    Route::delete('/lansia/delete/{uuid}', [LansiaController::class, 'destroy']);

    //
    // EXPORT
    //
    Route::get('/lansia/export', [LansiaController::class, 'export']);

    //
// PERAN & IZIN
//
Route::get('/roles', [RoleController::class, 'index']);
Route::get('/roles/create', [RoleController::class, 'create']);
Route::post('/roles/store', [RoleController::class, 'store']);
Route::get('/roles/edit/{id}', [RoleController::class, 'edit']);

Route::post('/roles/update/{id}', [RoleController::class, 'update']);

Route::delete('/roles/delete/{id}', [RoleController::class, 'destroy']);
});