<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index(){
        $users =User::all();

        return view('user.index', compact('users'));
    }



    public function create(){

        return view('user.create');
        }

    

    public function store(Request $request){

        $user = User::create($request->all());

        return $user;
    }



    public function show (User $user){
         
        return view('user.show',compact('user'));
    }



    public function edit(User $user){

        return view('user.edit', compact('user'));
    }



    public function update(Request $request, User $user){
        
        $user->nombre = $request->nombre;
        $user->direccion = $request->direccion;
        $user->celular = $request->celular;
        $user->save();

        return redirect()->route('user.index');
    }


    // Destroy encuentra la  y luego la elimina
    public function destroy(User $user){

    $user->delete();

    return redirect()->route('user.index');
    }
}
