<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InformacionUsuario extends Model
{
    use HasFactory;

    protected $table = 'InformacionUsuarios';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'genero',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id');
    }
}
