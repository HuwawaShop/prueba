<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon;

class Usuario extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'Usuarios';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nif',
        'nombre',
        'apellido',
        'fecha_nacimiento',
    ];

    public function informacion(): HasOne
    {
        return $this->hasOne(InformacionUsuario::class, 'id_usuario', 'id');
    }

    public function formularios(): HasMany
    {
        return $this->hasMany(FormularioUsuario::class, 'nif', 'nif');
    }

    /** Prueba 2 Scope por Ids */
    public function scopeIds($query, $ids)
    {
        if (!is_array($ids)) {
            $ids = [$ids];
        }

        $ids = array_filter($ids);

        if (empty($ids)) {
            return $query->where('id', -1);
        }

        return $query->whereIn('id', $ids);
    }

    /** Prueba 3 Scopes */
    public function scopeConNif($q)
    {
        return $q->whereNotNull('nif');
    }

    public function scopeSinFormularioUltimos90Dias($q)
    {
        $limite = Carbon::today()->subDays(90);

        return $q->whereDoesntHave('formularios', function ($qq) use ($limite) {
            $qq->where('fecha_registro', '>=', $limite);
        });
    }

    public function scopePorEdadSegunGenero($q)
    {
        $hoy = Carbon::today();
    
        return $q->whereHas('informacion', function ($info) use ($hoy) {
            $info->where(function ($w) use ($hoy) {
                $w->where('genero', 'M')
                  ->whereHas('usuario', fn($u) =>
                      $u->whereDate('fecha_nacimiento', '<=', $hoy->copy()->subYears(25))
                  )
                ->orWhere(function ($w2) use ($hoy) {
                    $w2->where('genero', 'F')
                       ->whereHas('usuario', fn($u) =>
                           $u->whereDate('fecha_nacimiento', '<=', $hoy->copy()->subYears(20))
                       );
                });
            });
        });
    }
}