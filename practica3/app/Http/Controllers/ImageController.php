<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class ImageController extends Controller
{
    public function show()
    {
        return view('registro');
    }
    public function create(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:25',
            'email'    => 'required|unique:users|email',
            'password' => 'required|confirmed|min:3',
            'img'      => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $rutaCarpeta = public_path("imagenes/imguser/");

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'rol'      => 'usuario',
            'password' => Hash::make($request->password),
        ]);
        if ($request->hasFile('img')) {
            if (!file_exists($rutaCarpeta)) {
                mkdir($rutaCarpeta, 0777, true);
            }

            $foto = $request->file('img');
            $nombreimg = time() . "_" . $foto->getClientOriginalName();
            $foto->move($rutaCarpeta, $nombreimg);

            Image::create([
                'ruta'    => 'imagenes/imguser/' . $nombreimg, 
                'user_id' => $user->id,
            ]);
        }
       return redirect()->route('index')->with('creado', 'creado');
    }
    public function validar(Request $re)
    {
       $re->validate([
            'email'    => 'required|email',
            'password' => 'required|min:3',
       ]);
       if (Auth::attempt(['email' => $re->email, 'password' => $re->password])) {
        //return view('inicio');
        //$persona = User::all(); para obtener todos los campos de la tabla
        $persona = auth()->user();//para obtener el usuario autentificado
        $imagen = Image::where('user_id',$persona->id)->get()->first();
        return view('inicio',compact('persona','imagen'));

        }
        return back()->with('error','Credenciales incorrectas');


       
    }
}
