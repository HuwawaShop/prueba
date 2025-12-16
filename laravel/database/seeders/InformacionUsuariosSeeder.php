<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InformacionUsuariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('InformacionUsuarios')->delete();

        DB::table('InformacionUsuarios')->insert([
            ['id_usuario'=>1,'genero'=>'F'],
            ['id_usuario'=>2,'genero'=>'M'],
            ['id_usuario'=>3,'genero'=>'F'],
            ['id_usuario'=>4,'genero'=>'F'],
            ['id_usuario'=>5,'genero'=>'M'],
            ['id_usuario'=>6,'genero'=>'F'],
            ['id_usuario'=>7,'genero'=>'M'],
            ['id_usuario'=>8,'genero'=>'F'],
            ['id_usuario'=>9,'genero'=>'M'],
            ['id_usuario'=>10,'genero'=>'F'],
            ['id_usuario'=>11,'genero'=>'M'],
            ['id_usuario'=>12,'genero'=>'F'],
            ['id_usuario'=>13,'genero'=>'M'],
            ['id_usuario'=>14,'genero'=>'F'],
            ['id_usuario'=>15,'genero'=>'F'],
            ['id_usuario'=>16,'genero'=>'M'],
            ['id_usuario'=>17,'genero'=>'F'],
            ['id_usuario'=>18,'genero'=>'M'],
            ['id_usuario'=>19,'genero'=>'F'],
            ['id_usuario'=>20,'genero'=>'M'],
            ['id_usuario'=>21,'genero'=>'F'],
            ['id_usuario'=>22,'genero'=>'M'],
            ['id_usuario'=>23,'genero'=>'F'],
            ['id_usuario'=>24,'genero'=>'M'],
            ['id_usuario'=>25,'genero'=>'F'],
            ['id_usuario'=>26,'genero'=>'M'],
            ['id_usuario'=>27,'genero'=>'F'],
            ['id_usuario'=>28,'genero'=>'M'],
            ['id_usuario'=>29,'genero'=>'F'],
            ['id_usuario'=>30,'genero'=>'F'],
            ['id_usuario'=>31,'genero'=>'F'],
            ['id_usuario'=>32,'genero'=>'M'],
            ['id_usuario'=>33,'genero'=>'F'],
            ['id_usuario'=>34,'genero'=>'M'],
            ['id_usuario'=>35,'genero'=>'F'],
            ['id_usuario'=>36,'genero'=>'M'],
            ['id_usuario'=>37,'genero'=>'F'],
            ['id_usuario'=>38,'genero'=>'M'],
            ['id_usuario'=>39,'genero'=>'F'],
            ['id_usuario'=>40,'genero'=>'M'],
            ['id_usuario'=>41,'genero'=>'F'],
            ['id_usuario'=>42,'genero'=>'M'],
            ['id_usuario'=>43,'genero'=>'F'],
            ['id_usuario'=>44,'genero'=>'M'],
            ['id_usuario'=>45,'genero'=>'F'],
            ['id_usuario'=>46,'genero'=>'M'],
            ['id_usuario'=>47,'genero'=>'F'],
            ['id_usuario'=>48,'genero'=>'M'],
            ['id_usuario'=>49,'genero'=>'F'],
            ['id_usuario'=>50,'genero'=>'F'],
            ['id_usuario'=>51,'genero'=>'F'],
            ['id_usuario'=>52,'genero'=>'M'],
            ['id_usuario'=>53,'genero'=>'M'],
            ['id_usuario'=>54,'genero'=>'F'],
            ['id_usuario'=>55,'genero'=>'M'],
            ['id_usuario'=>56,'genero'=>'F'],
            ['id_usuario'=>57,'genero'=>'M'],
            ['id_usuario'=>58,'genero'=>'F'],
            ['id_usuario'=>59,'genero'=>'M'],
            ['id_usuario'=>60,'genero'=>'F'],
            ['id_usuario'=>61,'genero'=>'M'],
            ['id_usuario'=>62,'genero'=>'F'],
            ['id_usuario'=>63,'genero'=>'M'],
            ['id_usuario'=>64,'genero'=>'F'],
            ['id_usuario'=>65,'genero'=>'M'],
            ['id_usuario'=>66,'genero'=>'F'],
            ['id_usuario'=>67,'genero'=>'M'],
            ['id_usuario'=>68,'genero'=>'F'],
            ['id_usuario'=>69,'genero'=>'M'],
            ['id_usuario'=>70,'genero'=>'F'],
            ['id_usuario'=>71,'genero'=>'M'],
            ['id_usuario'=>72,'genero'=>'F'],
            ['id_usuario'=>73,'genero'=>'M'],
            ['id_usuario'=>74,'genero'=>'F'],
            ['id_usuario'=>75,'genero'=>'M'],
            ['id_usuario'=>76,'genero'=>'F'],
            ['id_usuario'=>77,'genero'=>'M'],
            ['id_usuario'=>78,'genero'=>'F'],
            ['id_usuario'=>79,'genero'=>'M'],
            ['id_usuario'=>80,'genero'=>'F'],
        ]);
    }
}
