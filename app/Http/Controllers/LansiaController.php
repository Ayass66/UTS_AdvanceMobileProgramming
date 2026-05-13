<?php

namespace App\Http\Controllers;

use App\Models\Lansia;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LansiaController extends Controller
{
    public function index(Request $request)
    {
        $query = Lansia::query();

    // 🔍 Search nama / NIK
    if ($request->search) {
        $query->where('nama', 'like', '%' . $request->search . '%')
              ->orWhere('nik', 'like', '%' . $request->search . '%');
    }

    // 🎯 Filter status
    if ($request->status) {
        $query->where('status', $request->status);
    }

    $lansias = $query->get();

    return view('lansia.index', [
        'lansias' => $lansias,
        'lansias_json' => $lansias->toJson()
    ]);
    }
    public function create()
{
    return view('lansia.create');
}

public function store(Request $request)
{
    Lansia::create([
        'uuid' => Str::uuid(),
        'nama' => $request->nama,
        'nik' => $request->nik,
        'tanggal_lahir' => $request->tanggal_lahir,
        'umur' => $request->umur,
        'alamat' => $request->alamat,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
        'status' => $request->status,
    ]);

    return redirect('/lansia');
}

public function edit($uuid)
{
    $lansia = Lansia::where('uuid', $uuid)->first();

    if (!$lansia) {
        dd("Data tidak ditemukan, UUID: " . $uuid);
    }

    return view('lansia.edit', compact('lansia'));
}

public function update(Request $request, $uuid)
{
    $lansia = Lansia::where('uuid', $uuid)->first();

    if (!$lansia) {
        dd("Update gagal, UUID tidak ditemukan: " . $uuid);
    }

    $lansia->update($request->all());

    return redirect('/lansia');
}

public function destroy($uuid)
{
    $lansia = Lansia::where('uuid', $uuid)->first();

    if (!$lansia) {
        dd("Delete gagal, UUID tidak ditemukan: " . $uuid);
    }

    $lansia->delete();

    return redirect('/lansia');
}
public function export()
{
    $lansias = \App\Models\Lansia::all();

    $filename = "data_lansia.csv";

    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
    ];

    $callback = function() use ($lansias) {
        $file = fopen('php://output', 'w');

        // header kolom
        fputcsv($file, [
            'Nama','NIK','Tanggal Lahir','Umur','Status'
        ]);

        foreach ($lansias as $l) {
            fputcsv($file, [
                $l->nama,
                $l->nik,
                $l->tanggal_lahir,
                $l->umur,
                $l->status
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}