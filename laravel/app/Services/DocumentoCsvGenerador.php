<?php

namespace App\Services;

use App\Models\Documento;
use App\Exceptions\ValidaException;
use Illuminate\Support\Str;

class DocumentoCsvGenerador
{
    private const MAX_ATTEMPTS = 100;
    private const LENGTH = 12;

    public function generate(): string
    {
        for ($i = 1; $i <= self::MAX_ATTEMPTS; $i++) {

            $code = Str::upper(Str::random(self::LENGTH));

            $exists = Documento::where('csv', $code)->exists();

            if (! $exists) {
                return $code;
            }
        }

        throw ValidaException::conMensaje(
            'csv',
            'No se pudo generar un código CSV único tras varios intentos.'
        );
    }
}
