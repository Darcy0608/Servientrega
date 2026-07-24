<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Truker extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'celular',
        'poblacion',
        'salario',
        ]; 

        public function truck(){

        return $this->hasOne(Truck::class);
        }


        public function pakages(){

        return $this->hasMany(Pakage::class);
        }
}
