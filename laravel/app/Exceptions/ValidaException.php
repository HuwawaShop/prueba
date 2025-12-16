<?php

namespace App\Exceptions;

use Illuminate\Validation\ValidationException;

class ValidaException extends ValidationException
{
    public static function conMensaje(string $campo, string $mensaje): self
    {
        return self::withMessages([
            $campo => $mensaje,
        ]);
    }
}
