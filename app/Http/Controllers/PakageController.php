<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pakage;
use App\Models\Truker;
use App\Models\User;
use App\Models\Province;

class PakageController extends Controller
{
    //Punto 4.1. Listar todos las paquetes que a entregado un camionero
    public function index(){
        $pakages = Pakage::with(['usuario'])->get();

        return view('pakage.index', compact('pakages'));
    }



    public function create(){

        $trukers = Truker::all();
        $users = User::all();
        $provinces = Province::all();
        return view('pakage.create', compact('trukers', 'users', 'provinces'));
        }

    

    public function store(Request $request){

        $pakage = Pakage::create($request->all());

        return $pakage;
    }



    public function show (Pakages $pakage){
         
        return view('pakage.show',compact('pakage'));
    }



    public function edit(Pakage $pakage){

        return view('pakage.edit', compact('pakage'));
    }



    public function update(Request $request, Pakage $pakage){
        
        $pakage->descripcion = $request->descripcion;
        $pakage->direccion = $request->direccion;
        $pakage->save();

        return redirect()->route('pakage.index');
    }


    // Destroy encuentra la  y luego la elimina
    public function destroy(Pakage $pakage){

    $pakage->delete();

    return redirect()->route('pakage.index');
    }
}
