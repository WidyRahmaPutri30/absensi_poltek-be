<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BeritaAcara;

class BeritaAcaraController extends Controller
{
    public function getAll(Request $request)
    {
        $data = BeritaAcara::All();
        return $data;
    }

    public function create(Request $request)
    {
        $data = BeritaAcara::create([
            'tanggal' => $request->tanggal,
            'berita_acara' => $request->berita_acara,
        ]);

        return $data;
    }

    public function update(Request $request)
    {
        $data = BeritaAcara::find($request->id);
        $data->update($request->except('id'));

        return $data;
    }

    public function delete(Request $request)
    {
        $data = BeritaAcara::find($request->id);
        $data->delete();

        return true;
    }
}
