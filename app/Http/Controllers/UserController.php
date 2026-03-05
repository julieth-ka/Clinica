<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 

class UserController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            abort(403, 'Usuario no autenticado');
        }

        $role = $user->roles()->first();

        if (!$role) {
            abort(403, 'No tiene rol asignado');
        }

        return view($role->nombre . '.dashboard');
    }
}