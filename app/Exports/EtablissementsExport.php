<?php

namespace App\Exports;

use App\Models\Etablissement;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class EtablissementsExport implements FromQuery, WithHeadings
{
    /**
     * @return \Illuminate\Database\Query\Builder
     */
    public function query()
    {   
        return DB::table('etablissements')
            ->leftJoin('internets', 'etablissements.id', '=', 'internets.etablissement_id')
            ->leftJoin('materiels', 'etablissements.id', '=', 'materiels.etablissement_id')
            ->select(
                'etablissements.id',
                'etablissements.nom',
                'etablissements.commune',
                'etablissements.milieu',
                'etablissements.cycle',
                'etablissements.type as etablissement_type',
                'etablissements.ref_type',
                'etablissements.nb_eleves',
                'etablissements.nb_classes',
                'internets.type as internet_type',
                'internets.etat as internet_etat',
                'internets.operateur as internet_operateur',
                'materiels.type as materiels_type',
                'materiels.description as materiels_description',
                'materiels.etat as materiels_etat',
                'materiels.date_reception'
            )
            ->orderBy('etablissements.id', 'asc');
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Gresa',
            'Nom',
            'Commune',
            'Milieu',
            'Cycle',
            'Type Etablissement',
            'Ref_Type',
            'Nb_Eleves',
            'Nb_Classes',
            'Type Internet',
            'Etat Internet',
            'Operateur Internet',
            'Type Materiels',
            'Description Materiels',
            'Etat Materiels',
            'Date Reception Materiels'
        ];
    }
}
