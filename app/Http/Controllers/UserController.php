<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function getAll(Request $request)
    {
        $data = User::All();
        return $data;
    }

    public function create(Request $request)
    {
        $data = User::create([
            'role_id' => $request->role_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'username' => $request->username,
            'password' => $request->password,
            'photo' => $request->photo,
        ]);

        return $data;
    }

    public function update(Request $request)
    {
        $data = User::find($request->id);
        $data->update($request->except('id'));

        return $data;
    }

    public function delete(Request $request)
    {
        $data = User::find($request->id);
        $data->delete();

        return true;
    }
}
