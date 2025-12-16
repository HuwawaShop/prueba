<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Usuario;
use Carbon\Carbon;

class UsuariosPorRangoEdad extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:usuarios-por-rango-edad';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Muestra usuarios filtrados agrupados por rangos de edad';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $hoy = Carbon::today();

        $usuarios = Usuario::query()
            ->conNif()
            ->sinFormularioUltimos90Dias()
            ->porEdadSegunGenero()
            ->get(['id', 'nif', 'fecha_nacimiento']);

        $resultado = $usuarios
            ->map(function ($usuario) use ($hoy) {
                $edad = Carbon::parse($usuario->fecha_nacimiento)->age;

                $inicio = intdiv($edad, 10) * 10;
                $fin = $inicio + 9;

                return "{$inicio}-{$fin}";
            })
            ->countBy()
            ->sortKeys()
            ->toArray();

        $this->info('Usuarios por rango de edad:');
        $this->line(json_encode(
            $resultado,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        ));

        return self::SUCCESS;
    }
}
