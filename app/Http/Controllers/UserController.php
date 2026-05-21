<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function showPhothos()
    {
        $photos = Photo::get();
        return view('usuario.home', compact('photos'));
    }

    public function create()
    {
        return view('Usuario.store');
    }

    public function store(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|max:2040'
        ], [
            'archivo.required' => 'Este campo es obligatorio'
        ]);

        $archivo = $request->archivo->store('archivo', 'public');

        Photo::create([
            'imagen' => $archivo,
            'user_id' => Auth::user()->id
        ]);

        return redirect()->route('usuarios.home');
    }

    public function borrar(Photo $photo)
{
    if (Gate::allows('delete-photo', $photo)) {

        Storage::disk('public')->delete($photo->imagen);
        $photo->delete();

        return redirect()->route('usuarios.home');
    }

    abort(403);
}

    public function edit(Photo $photo)
    {
        return view('usuario.edit', compact('photo'));
    }

    public function update(Request $request, Photo $photo)
    {
        $request->validate([
            'archivo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('archivo')) {

            if ($photo->imagen && Storage::disk('public')->exists($photo->imagen)) {
                Storage::disk('public')->delete($photo->imagen);
            }


            $ruta = $request->archivo->store('archivo', 'public');


            $photo->imagen = $ruta;
        }

        $photo->save();

       return redirect()->route('usuarios.home');
    }
}
