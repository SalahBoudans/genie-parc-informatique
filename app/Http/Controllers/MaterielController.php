<?php

namespace App\Http\Controllers;

use App\Exports\MaterielsExport;
use App\Imports\MaterielsImport;
use App\Models\Materiel;
use Illuminate\Http\Request;
use App\Models\Etablissement;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class MaterielController extends Controller
{
    public function __construct()
    {
        $this->middleware('is_admin')->only('create');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    if ($request->search) {
        $materiels = DB::table('materiels')
            ->join('etablissements', 'materiels.etablissement_id', '=', 'etablissements.id')
            ->select('materiels.etablissement_id', 'materiels.description', 'materiels.id','materiels.etat', 'materiels.type', 'materiels.date_reception', 'etablissements.nom')
            ->where(function ($query) use ($request) {
                $query->where('materiels.type', 'like', '%' . $request->search . '%')
                ->orWhere('etablissements.nom', 'like', '%' . $request->search . '%');
            })
            ->paginate(25);
    }
    else
            $materiels = DB::table('materiels')
            ->join('etablissements', 'materiels.etablissement_id', '=', 'etablissements.id')
            ->select('materiels.etablissement_id', 'materiels.description', 'materiels.id', 'materiels.etat', 'materiels.type', 'materiels.date_reception', 'etablissements.nom')
            ->paginate(25);
    
    return view('materiel.index', [
        'materiels' => $materiels,
        'title' => 'Laravel-Materiel'
    ]);
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('materiel.create',[
            'title'=>'Laravel-Ajouter-Materiel'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required|unique:materiels',
            'type' => 'required',
            'date_reception' => 'required',
            'description' => 'required',
            'etablissement_id' => 'required|exists:etablissements,id',
        ]);
        $etab = Etablissement::find($request->etablissement_id);
        $materiel = new Materiel;
        $materiel->id = $request->id;
        $materiel->type = $request->type;
        $materiel->date_reception = $request->date_reception;
        $materiel->description = $request->description;
        $materiel->etat = $request->etat;
        $materiel->etablissement()->associate($etab)->save();
        return to_route('materiel.index')->with('success', "le Materiel a été créé");
    }

    /**
     * Display the specified resource.
     */
    public function export() 
    {
        return Excel::download(new MaterielsExport, 'materiels.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        $file = $request->file('file');

        Excel::import(new MaterielsImport, $file);

        return redirect()->back()->with('success', 'Données importées avec succès!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'etat' => 'required',
            'date_reception' => 'required',
            'description' => 'required',
        ]);
        // $etab = Etablissement::find($request->gresa);
        $materiel = Materiel::findorFail($request->id);
        // $materiel->id = $request->id;
        $materiel->type = $request->type;
        $materiel->date_reception = $request->date_reception;
        $materiel->description = $request->description;
        $materiel->etat = $request->etat;
        $materiel->save();
        return back()->with('success', "le Materiel a été mis à jour");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        Materiel::findorFail($request->id)->delete();
        return back()->with('success', "l'etablissement a été supprimée");

    }
}
