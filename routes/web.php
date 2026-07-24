<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PakageController;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\TruckController;
use App\Http\Controllers\TrukerController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


// Trukers (Camioneros)
Route::get('truker/index', [TrukerController::class, 'index'])->name('truker.index');
Route::get('truker/create', [TrukerController::class, 'create'])->name('truker.create');
Route::post('truker/store', [TrukerController::class, 'store'])->name('truker.store');
Route::get('truker/show/{truker}', [TrukerController::class, 'show'])->name('truker.show');
Route::get('truker/{truker}/editar', [TrukerController::class, 'edit'])->name('truker.edit');
Route::put('truker/{truker}', [TrukerController::class, 'update'])->name('truker.update');
Route::delete('truker/{truker}', [TrukerController::class, 'destroy'])->name('truker.destroy');

// Users (Usuarios)
Route::get('user/index', [UserController::class, 'index'])->name('user.index');
Route::get('user/create', [UserController::class, 'create'])->name('user.create');
Route::post('user/store', [UserController::class, 'store'])->name('user.store');
Route::get('user/show/{user}', [UserController::class, 'show'])->name('user.show');
Route::get('user/{user}/editar', [UserController::class, 'edit'])->name('user.edit');
Route::put('user/{user}', [UserController::class, 'update'])->name('user.update');
Route::delete('user/{user}', [UserController::class, 'destroy'])->name('user.destroy');

// Pakages (Paquetes)
Route::get('pakage/index', [PakageController::class, 'index'])->name('pakage.index');
Route::get('pakage/create', [PakageController::class, 'create'])->name('pakage.create');
Route::post('pakage/store', [PakageController::class, 'store'])->name('pakage.store');
Route::get('pakage/show/{pakage}', [PakageController::class, 'show'])->name('pakage.show');
Route::get('pakage/{pakage}/editar', [PakageController::class, 'edit'])->name('pakage.edit');
Route::put('pakage/{pakage}', [PakageController::class, 'update'])->name('pakage.update');
Route::delete('pakage/{pakage}', [PakageController::class, 'destroy'])->name('pakage.destroy');

// Trucks (Camiones)
Route::get('truck/index', [TruckController::class, 'index'])->name('truck.index');
Route::get('truck/create', [TruckController::class, 'create'])->name('truck.create');
Route::post('truck/store', [TruckController::class, 'store'])->name('truck.store');
Route::get('truck/show/{truck}', [TruckController::class, 'show'])->name('truck.show');
Route::get('truck/{truck}/editar', [TruckController::class, 'edit'])->name('truck.edit');
Route::put('truck/{truck}', [TruckController::class, 'update'])->name('truck.update');
Route::delete('truck/{truck}', [TruckController::class, 'destroy'])->name('truck.destroy');

// Provinces (Provincias)
Route::get('province/index', [ProvinceController::class, 'index'])->name('province.index');
Route::get('province/create', [ProvinceController::class, 'create'])->name('province.create');
Route::post('province/store', [ProvinceController::class, 'store'])->name('province.store');
Route::get('province/show/{province}', [ProvinceController::class, 'show'])->name('v.show');
Route::get('province/{province}/editar', [ProvinceController::class, 'edit'])->name('province.edit');
Route::put('province/{province}', [ProvinceController::class, 'update'])->name('province.update');
Route::delete('province/{province}', [ProvinceController::class, 'destroy'])->name('province.destroy');