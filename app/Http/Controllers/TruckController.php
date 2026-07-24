<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use\App\Models\Truck;

class TruckController extends Controller
{
    //Punto 4.3. Listar todos los camiones con sus camioneros y sus paquetes
    public function index(){

        $trucks = Truck::with(['truker', 'pakage'])->get();

        return view('truck.index', compact('trucks'));
    }



    public function create(){

        return view('truck.create');
        }

    

    public function store(Request $request){

        $truck = Truck::create($request->all());

        return $truck;
    }



    public function show (Truck $truck){
         
        return view('truck.show',compact('truck'));
    }



    public function edit(Truck $truck){

        return view('truck.edit', compact('truck'));
    }



    public function update(Request $request, Truck $truck){
        
        $truck->placa = $request->placa;
        $truck->cilindrada = $request->cilindrada;
        $truck->modelo = $request->modelo;
        $truck->save();

        return redirect()->route('truck.index');
    }


    // Destroy encuentra la  y luego la elimina
    public function destroy(Truck $truck){

    $truck->delete();

    return redirect()->route('truck.index');
    }
}
