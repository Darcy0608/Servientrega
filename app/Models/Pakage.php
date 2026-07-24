<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pakage extends Model
{
    use HasFactory;

    protected $fillable = [
        'descripcion',
        'direccion',
        'user_id',
        'truker_id',
        'province_id',
        ]; 


        public function users(){

        return $this->belongsTo(User::class);
        }


        public function province(){

        return $this->belongsTo(Province::class);
        }


        public function trukers(){

        return $this->belongsTo(Truker::class);
        }
}
