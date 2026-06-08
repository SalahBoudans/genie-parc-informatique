<?php

namespace App\Http\Controllers;

use App\Models\Internet;
use Illuminate\Http\Request;
use App\Models\Etablissement;
use App\Exports\InternetsExport;
use App\Imports\InternetsImport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class InternetController extends Controller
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
    if($request->search){
    $internets = DB::table('internets')
            ->join('etablissements', 'internets.etablissement_id', '=', 'etablissements.id')
            ->select('internets.etablissement_id', 'internets.operateur', 'internets.id','internets.etat', 'internets.type','etablissements.nom')
            ->where(function ($query) use ($request) {
            $query->where('internets.type', 'like', '%' . $request->search . '%')
            ->orWhere('etablissements.nom', 'like', '%' . $request->search . '%');
            })
            ->paginate(25);
    }
    else{
        $internets = DB::table('internets')
        ->join('etablissements', 'internets.etablissement_id', '=', 'etablissements.id')
        ->select('internets.etablissement_id', 'internets.operateur', 'internets.id','internets.etat', 'internets.type','etablissements.nom')
        ->paginate(25);
        }
        
    return view('internet.index', [
        'internets' => $internets,
        'title' => 'Laravel-Internets'
    ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('internet.create',[
            'title'=>'Laravel-Ajouter-Internet'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required|unique:internets',
            'type' => 'required',
            'operateur' => 'required',
            'etablissement_id' => 'required|exists:etablissements,id',
        ]);
        $etab = Etablissement::find($request->etablissement_id);
        $internet = new Internet();
        $internet->id = $request->id;
        $internet->type = $request->type;
        $internet->operateur = $request->operateur;
        $internet->etat = $request->etat;
        $internet->etablissement()->associate($etab)->save();
        return to_route('internet.index')->with('success', "le internet a été créé");

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function export() 
    {
        return Excel::download(new InternetsExport, 'internets.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        $file = $request->file('file');

        Excel::import(new InternetsImport, $file);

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
            'operateur' => 'required',
        ]);
        // $etab = Etablissement::find($request->gresa);
        $materiel = Internet::findorFail($request->id);
        // $materiel->id = $request->id;
        $materiel->type = $request->type;
        $materiel->operateur = $request->operateur;
        $materiel->etat = $request->etat;
        $materiel->save();
        return back()->with('success', "l'Internet a été mis à jour");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        Internet::findorFail($request->id)->delete();
        return back()->with('success', "l'etablissement a été supprimée");
    }
}
