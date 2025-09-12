<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comprador extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'compradores';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'raffle_number_id',
        'nombre',
        'apellido',
        'telefono',
        'comprobante',
        'referencia',
    ];

    /**
     * Get the raffle number associated with the comprador.
     */
    public function raffle_number()
    {
        return $this->belongsTo(RaffleNumber::class, 'raffle_number_id');
    }
}