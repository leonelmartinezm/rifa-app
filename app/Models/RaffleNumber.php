<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RaffleNumber extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'status',
    ];

    /**
     * Define la relación con el comprador.
     * Un número de la rifa puede ser comprado por un solo comprador.
     */
    public function comprador()
    {
        return $this->hasOne(Comprador::class);
    }
}
