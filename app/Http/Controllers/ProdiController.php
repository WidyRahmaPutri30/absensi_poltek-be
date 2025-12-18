<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Prodi;

class ProdiController extends Controller
{
    public function getAll(Request $request)
    {
        $data = Prodi::All();
        return $data;
    }

    public function create(Request $request)
    {
        $data = Prodi::create([
            'program_studi' => $request->program_studi,
            'kode_prodi' => $request->kode_prodi,
            'status' => $request->status,
        ]);

        return $data;
    }

    public function update(Request $request)
    {
        $data = Prodi::find($request->id);
        $data->update($request->except('id'));

        return $data;
    }

    public function delete(Request $request)
    {
        $data = Prodi::find($request->id);
        $data->delete();

        return true;
    }
}
