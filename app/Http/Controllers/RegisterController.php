<?php

namespace App\Http\Controllers;

use App\Models\register;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{

    public function index()
    {
        //
    }


    public function create(){
        return view('Register.store');
    }

    public function store(Request $request){
        $validate = $request->validate([
           'name'=>'required',
            'email'=>'required|email',
            'password'=>['required']
        ],[
            '*.required'=>'Este campo es obligatorio',
            '*.email'=>'El formato debe ser de un email',
            '*.password'=>'La contraseña no cumple las condiciones requeridas'
        ]);

       $user = User::create($validate);

       Auth::login($user);
       return redirect()->route('usuarios.home');
    }
    public function show(register $register)
    {

    }


    public function edit(register $register)
    {
        //
    }

    public function update(Request $request, register $register)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(register $register)
    {
        //
    }
}
