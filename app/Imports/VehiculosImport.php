<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToArray;

class VehiculosImport implements ToArray
{
    public function array(array $array): void
    {
        // Esta clase solo sirve para que Excel::toArray() funcione.
        // No procesamos nada aquí porque la lógica está en el comando.
    }
}