<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FormularioUsuariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('FormularioUsuarios')->delete();

        DB::table('FormularioUsuarios')->insert([
            ['nif'=>'12345678A','fecha_registro'=>'2024-03-10T08:30:00'],
            ['nif'=>'98765432B','fecha_registro'=>'2024-03-10T09:15:00'],
            ['nif'=>'45678901C','fecha_registro'=>'2024-03-10T10:00:00'],
            ['nif'=>'23456789D','fecha_registro'=>'2024-03-10T11:45:00'],
            ['nif'=>'78901234E','fecha_registro'=>'2024-03-10T12:30:00'],
            ['nif'=>'56789012F','fecha_registro'=>'2024-03-10T13:15:00'],
            ['nif'=>'34567890G','fecha_registro'=>'2024-03-10T14:00:00'],
            ['nif'=>'01234567H','fecha_registro'=>'2024-03-10T14:45:00'],
            ['nif'=>'89012345I','fecha_registro'=>'2024-03-10T15:30:00'],
            ['nif'=>'67890123J','fecha_registro'=>'2024-03-10T16:15:00'],
            ['nif'=>'45678901K','fecha_registro'=>'2024-03-10T17:00:00'],
            ['nif'=>'23456789L','fecha_registro'=>'2024-03-10T17:45:00'],
            ['nif'=>'78901234M','fecha_registro'=>'2024-03-10T18:30:00'],
            ['nif'=>'56789012N','fecha_registro'=>'2024-03-10T19:15:00'],
            ['nif'=>'34567890O','fecha_registro'=>'2024-03-10T20:00:00'],
            ['nif'=>'01234567P','fecha_registro'=>'2024-03-10T20:45:00'],
            ['nif'=>'89012345Q','fecha_registro'=>'2024-03-10T21:30:00'],
            ['nif'=>'67890123R','fecha_registro'=>'2024-03-10T22:15:00'],
            ['nif'=>'45678901S','fecha_registro'=>'2024-03-10T23:00:00'],
            ['nif'=>'23456789T','fecha_registro'=>'2024-03-11T08:30:00'],
            ['nif'=>'78901234U','fecha_registro'=>'2024-03-11T09:15:00'],
            ['nif'=>'56789012V','fecha_registro'=>'2024-03-11T10:00:00'],
            ['nif'=>'34567890W','fecha_registro'=>'2024-03-11T11:45:00'],
            ['nif'=>'01234567X','fecha_registro'=>'2024-03-11T12:30:00'],
            ['nif'=>'89012345Y','fecha_registro'=>'2024-03-11T13:15:00'],
            ['nif'=>'67890123Z','fecha_registro'=>'2024-03-11T14:00:00'],
            ['nif'=>'45678901A','fecha_registro'=>'2024-03-11T14:45:00'],
            ['nif'=>'23456789B','fecha_registro'=>'2024-03-11T15:30:00'],
            ['nif'=>'78901234C','fecha_registro'=>'2024-03-11T16:15:00'],
            ['nif'=>'56789012D','fecha_registro'=>'2024-03-11T17:00:00'],
            ['nif'=>'34567890E','fecha_registro'=>'2024-03-11T17:45:00'],
            ['nif'=>'01234567F','fecha_registro'=>'2024-03-11T18:30:00'],
            ['nif'=>'89012345G','fecha_registro'=>'2024-03-11T19:15:00'],
            ['nif'=>'67890123H','fecha_registro'=>'2024-03-11T20:00:00'],
            ['nif'=>'45678901I','fecha_registro'=>'2024-03-11T20:45:00'],
            ['nif'=>'23456789J','fecha_registro'=>'2024-03-11T21:30:00'],
            ['nif'=>'78901234K','fecha_registro'=>'2024-03-11T22:15:00'],
            ['nif'=>'56789012L','fecha_registro'=>'2024-03-11T23:00:00'],
            ['nif'=>'34567890M','fecha_registro'=>'2024-03-12T08:30:00'],
            ['nif'=>'01234567N','fecha_registro'=>'2024-03-12T09:15:00'],
            ['nif'=>'89012345O','fecha_registro'=>'2024-03-12T10:00:00'],
            ['nif'=>'67890123P','fecha_registro'=>'2024-03-12T11:45:00'],
            ['nif'=>'45678901Q','fecha_registro'=>'2024-03-12T12:30:00'],
            ['nif'=>'23456789R','fecha_registro'=>'2024-03-12T13:15:00'],
            ['nif'=>'35353535K','fecha_registro'=>'2024-03-12T14:00:00'],
            ['nif'=>'56789012T','fecha_registro'=>'2024-03-12T14:45:00'],
            ['nif'=>'34567890U','fecha_registro'=>'2024-03-12T15:30:00'],
            ['nif'=>'01234567V','fecha_registro'=>'2024-03-12T16:15:00'],
        ]);
    }
}
