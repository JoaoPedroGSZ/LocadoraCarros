<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Database\Factories\HasFactory;
use Database\Migrations\Carros;



class Carro extends Model
{
    

    protected $fillable = [
        'modelo',
        'marca',
        'ano',
        'placa',
        'status',
    ];
}
