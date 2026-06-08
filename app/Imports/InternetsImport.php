<?php

namespace App\Imports;

use App\Models\Internet;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class InternetsImport implements ToModel,WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \App\Models\Internet
     */
    public function model(array $row)
    {
        return new Internet([
            'id'     => $row['id'],
            'type'    => $row['type_internet'],
            'etat' => $row['etat_internet'], 
            'operateur' => $row['operateur_internet'], 
            'etablissement_id' => $row['gresa'], 
        ]);
    }
}
