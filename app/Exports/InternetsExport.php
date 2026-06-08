<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class InternetsExport implements FromQuery, WithHeadings
{
    /**
     * @return \Illuminate\Database\Query\Builder
     */
    public function query()
    {
        // return DB::table('internets')
        // ->select('id', 'type','etat','operateur','etablissement_id')
        // ->orderBy('id', 'asc');
        return DB::table('internets')
        ->join('etablissements', 'internets.etablissement_id', '=', 'etablissements.id')
        ->select('internets.etablissement_id','etablissements.nom','internets.id', 'internets.type','internets.etat','internets.operateur')
        ->orderBy('id', 'asc');
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return ['Gresa','Nom_Etablissement','ID_internet', 'Type','Etat','Operateur'];
    }
}

