<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SesionController extends Controller{


    public function create(){
        return view('sesion.login');
    }

    public function store(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $attributes = $request->only(['email', 'password']);


        if (!Auth::attempt($attributes)) {
            throw ValidationException::withMessages([
                'email' => 'Esas credenciales no son correctas.'
            ]);
        }
        $request->session()->regenerate();
        return redirect()->route('usuarios.home');
    }
}
