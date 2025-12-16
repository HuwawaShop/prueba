<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FormularioUsuario extends Model
{
    use HasFactory;

    protected $table = 'FormularioUsuarios';

    public $timestamps = false;

    protected $fillable = [
        'nif',
        'fecha_registro',
    ];

    protected $casts = [
        'fecha_registro' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'nif', 'nif');
    }
}
