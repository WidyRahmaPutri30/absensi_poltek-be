<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    public function getAll(Request $request)
    {
        $data = Role::All();
        return $data;
    }

    public function create(Request $request)
    {
        $data = Role::create([
            'name' => $request->name,
        ]);

        return $data;
    }

    public function update(Request $request)
    {
        $data = Role::find($request->id);
        $data->update($request->except('id'));

        return $data;
    }

    public function delete(Request $request)
    {
        $data = Role::find($request->id);
        $data->delete();

        return true;
    }

    
}