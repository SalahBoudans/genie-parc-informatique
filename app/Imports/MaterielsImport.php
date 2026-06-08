<?php

namespace App\Imports;

use DateTime;
use App\Models\Materiel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MaterielsImport implements ToModel,WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return Materiel|null
     */
    public function model(array $row)
    {
        return new Materiel([
            'id'     => $row['id'],
            'type'    => $row['type_materiel'], 
            'description' => $row['description_materiel'],
            'etat' => $row['etat_materiel'],
            'date_reception' => new DateTime($row['date_reception']),
            'etablissement_id' => $row['gresa'],
        ]);
    }
}

