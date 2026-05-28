<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(){
        $usuarios = User::all();
        return view ('admin.index', compact('usuarios'));
    }
    public function guardar(Request $request){
        $request ->validate([
            'name'=>'required|string|max:59',
            'username'=>'required|string|unique:users|max:39',
            'email'=>'required|email|unique:users|max:39',
            'password'=>'required|min:6',
            'rol'=>'required',
        ]);
        User::create([
            'name'=>$request->name,
            'username'=>$request->username,
            'email'=>$request->email,
            'password'=> bcrypt($request->password),
            'rol'=>$request->rol,
        ]);
        return redirect()->route('admin.index');
    }

    public function editar($id){
        $usuario = User::findOrFail($id);
        return view('admin.editar', compact('usuario'));
    }
    public function actualizar(Request $request, $id){
        $usuario=User::findOrFail($id);
        $request->validate([
            'name'=>'required|string|max59',
            'email'=>'required|email|max:39',
            'rol'=>'required',
        ]);
        $datos=[
            'name'=>$request->name,
            'email'=>$request->email,
            'rol'=>$request->rol,
        ];
        if($request->password){
            $datos['password']=bcrypt($request->password);
        }
        $usuario->update($datos);
        return redirect()->route('admin.index');
    }
    public function eliminar($id){
        User::findOrFail($id)->delete();
        return redirect()->route('admin.index');
    }
}
