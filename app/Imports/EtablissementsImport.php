<?php

namespace App\Imports;

use App\Models\Etablissement;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class EtablissementsImport implements ToModel,WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return Etablissement|null
     */
    public function model(array $row)
    {
        return new Etablissement([
            'id'     => $row['gresa'],
            'nom'    => $row['nom'], 
            'commune' => $row['commune'],
            'milieu' => $row['milieu'],
            'cycle' => $row['cycle'],
            'type' => $row['type'],
            'ref_type' => $row['ref_type'],
            'nb_eleves' => $row['nb_eleves'],
            'nb_classes' => $row['nb_classes'],
        ]);
    }
    
}
