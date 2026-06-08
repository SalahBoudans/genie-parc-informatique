<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MaterielsExport implements FromQuery, WithHeadings
{
    /**
     * @return \Illuminate\Database\Query\Builder
     */
    public function query()
    {
        return DB::table('materiels')
        ->join('etablissements', 'materiels.etablissement_id', '=', 'etablissements.id')
        ->select('materiels.etablissement_id','etablissements.nom', 'materiels.id','materiels.type', 'materiels.description',  'materiels.etat',  'materiels.date_reception' )
        ->orderBy('id', 'asc');        
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return ['Gresa','Nom_Etablissement', 'ID','Type','Description','Etat','Date_Reception'];
    }
}
