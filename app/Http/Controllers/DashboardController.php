<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Internet;
use App\Models\Materiel;
use Illuminate\Http\Request;
use App\Models\Etablissement;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request){

        $Etablissement = Etablissement::count();
        $Internet = Internet::count();
        $SMM = DB::table('materiels')->where('type','smm')->count();
        $VMM = DB::table('materiels')->where('type','vmm')->count();
        $users = User::count();

                // table in dashboard
        if($request->search){
        $materiels = DB::table('etablissements')
                    ->leftJoin('materiels', 'etablissements.id', '=', 'materiels.etablissement_id')
                    ->select('etablissements.id', 'etablissements.nom', DB::raw('COUNT(CASE WHEN materiels.type = "VMM" THEN 1 END) AS vmm_count'), DB::raw('COUNT(CASE WHEN materiels.type = "SMM" THEN 1 END) AS smm_count'))
                    ->groupBy('etablissements.id', 'etablissements.nom')
                    ->where('etablissements.id','like',"%$request->search%")
                    ->orWhere('etablissements.nom','like',"%$request->search%")
                    ->paginate(6);
        }else{
            $materiels = DB::table('etablissements')
                    ->leftJoin('materiels', 'etablissements.id', '=', 'materiels.etablissement_id')
                    ->select('etablissements.id', 'etablissements.nom', DB::raw('COUNT(CASE WHEN materiels.type = "VMM" THEN 1 END) AS vmm_count'), DB::raw('COUNT(CASE WHEN materiels.type = "SMM" THEN 1 END) AS smm_count'))
                    ->groupBy('etablissements.id', 'etablissements.nom')
                    ->paginate(6);
        }

                // Établissements possédant des materiels et Internet
            $all = Etablissement::has('Materiels')->has('Internet')->count();

                // Établissements possédant des materiels et Internet
            $just_M = Etablissement::has('Materiels')->doesntHave('Internet')->count();
            
                // Établissements possédant seulement l'Internet
            $just_I = Etablissement::doesntHave('Materiels')->has('Internet')->count();

                // Établissements sans matériels et Internet
            $all_non = Etablissement::doesntHave('Materiels')->doesntHave('Internet')->count();
            
        return view('dashboard',[
            'title' => "Page d'accueil",
            'Etablissement' => $Etablissement,
            'Internet' => $Internet,
            'materiels' => $materiels,
            'SMM' => $SMM,
            'VMM' => $VMM,
            'users' => $users,
            'all' => $all,
            'just_M' => $just_M,
            'just_I' => $just_I,
            'all_non' => $all_non,
        ]);
    }
}
