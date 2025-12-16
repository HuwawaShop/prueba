<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Documento;

class GenerarDocumentoCsv extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generar-documento-csv {nombre}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crea un documento con código CSV único';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $documento = Documento::createWithCsv([
            'nombre' => $this->argument('nombre'),
        ]);

        $this->info("Documento creado correctamente");
        $this->line("Nombre: {$documento->nombre}");
        $this->line("CSV: {$documento->csv}");

        return self::SUCCESS;
    }
}
