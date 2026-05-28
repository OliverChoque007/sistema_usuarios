<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(){
        return view('auth.login');    
    }

    public function login(Request $request){

        $request->validate([
            'username'=>'required', 
            'password'=>'required',
        ]);
        $credenciales=[
            'username' => $request ->username,
            'password' =>$request -> password,
        ];

        if (Auth::attempt($credenciales)){
            $usuario = Auth::user();
            if($usuario->rol ==='admin'){
                return redirect()->route('admin.index');
            }
            else{
                return redirect ()->route('usuario.perfil');
            }
        }

        return back()->withErrors(['username'=> 'USER O PASSWORD INCORRECTOS']);
    } 
    
    public function logout(Request $request){
        Auth::logout();
        return redirect()->route('login');
    }
}
