<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Services\DocumentoCsvGenerador;

class Documento extends Model
{
    protected $table = 'documentos';

    protected $fillable = [
        'nombre',
        'csv',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $documento) {
            if (empty($documento->csv)) {
                $documento->csv = $documento->generarCodigoCsvUnico();
            }
        });
    }

    public function generarCodigoCsvUnico(): string
    {
        $intentosMaximos = 100;

        for ($intento = 1; $intento <= $intentosMaximos; $intento++) {

            $codigo = Str::upper(Str::random(12));

            $existe = self::query()->where('csv', $codigo)->exists();

            if (! $existe) {
                return $codigo;
            }
        }

        throw ValidationException::withMessages([
            'csv' => 'No hay códigos CSV disponibles: se superaron 100 intentos generando un código único.',
        ]);
    }

    public static function createWithCsv(array $data): self
    {
        $generator = app(DocumentoCsvGenerador::class);

        $data['csv'] = $generator->generate();

        return self::create($data);
    }
}
