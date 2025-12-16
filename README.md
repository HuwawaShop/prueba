Prueba técnica Laravel

Esta prueba se ha resuelto utilizando Laravel y Eloquent sobre SQL Server, levantando el entorno con Docker y PHP 8.2.

Prueba 1

La generación del código CSV se ha implementado en el modelo Documento controlando los intentos.

Se ha creado el comando Artisan app:generar-documento-csv "nombre", que permite crear un documento desde consola y visualizar el código generado.

![Comando ejecutado](laravel/screenshots/DocumentoCSV.PNG)

Prueba 2

Se ha creado el scope "scopeIds" que permite consultar por uno o varios identificadores, aceptando tanto un valor único como un array.

Prueba 3

La consulta se ha construido con Eloquent, excluyendo usuarios con registros en los últimos 90 días, filtrando por género y edad con fechas límite y realizando el conteo por rangos de edad. Para ejecutar la consulta y mostrar el resultado se ha creado el comando Artisan app:conteo-usuarios-rango-edad.

![Comando ejecutado](laravel/screenshots/UsuariosPorRango.PNG)

Prueba 4

1. ¿Puedes acceder a `$table` desde `UsuarioPremium`?
    Desde UsuarioPremium se puede acceder a $table al ser protected.

2. ¿Puedes acceder a `$claveInterna`?
    Se puede acceder únicamente desde la misma clase.

3. ¿Puedes usar `esAdmin()` en la clase hija?
    Puede usarse por herencia al ser protected.

4. ¿Puedes usar `getNombreCompletoAttribute()`?
    El método es público y puede utilizarse sin restricciones.

```php
<?php
class Usuario extends Model {
    protected $table = 'usuarios';
    private $claveInterna = 'secret';
    
    protected function esAdmin(): bool {
        return $this->rol === 'admin';
    }
    
    public function getNombreCompletoAttribute(): string {
        return "{$this->nombre} {$this->apellido}";
    }
}

class UsuarioPremium extends Usuario {
    public function mostrarInfo(): void {
    }
}

