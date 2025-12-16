<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Documento;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DocumentoCsvTest extends TestCase
{
    use RefreshDatabase;

    public function test_crea_un_documento_con_csv_unico()
    {
        $documento = Documento::create([
            'nombre' => 'Documento de prueba',
        ]);

        $this->assertNotNull($documento->csv);
        $this->assertEquals(12, strlen($documento->csv));
    }

    public function test_el_csv_generado_no_se_repite()
    {
        $doc1 = Documento::create(['nombre' => 'Doc 1']);
        $doc2 = Documento::create(['nombre' => 'Doc 2']);

        $this->assertNotEquals($doc1->csv, $doc2->csv);
    }
}
