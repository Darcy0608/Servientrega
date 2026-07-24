<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Province;

class ProvinceController extends Controller
{
    public function index(){

        $provinces = Province::all();

        return view('province.index', compact('provinces'));
    }



    public function create(){

        return view('province.create');
        }

    

    public function store(Request $request){

        $province = Province::create($request->all());

        return $province;
    }



    public function show (Province $province){
         
        return view('province.show',compact('province'));
    }



    public function edit(Province $province){

        return view('province.edit', compact('province'));
    }



    public function update(Request $request, Province $province){
        
        $province->nombre = $request->nombre;
        $province->departamento = $request->departamento;
        $province->save();

        return redirect()->route('province.index');
    }


    // Destroy encuentra la  y luego la elimina
    public function destroy(Province $province){

    $province->delete();

    return redirect()->route('province.index');
    }
}
