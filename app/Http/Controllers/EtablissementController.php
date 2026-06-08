<?php

namespace App\Http\Controllers;

use App\Models\Internet;
use Illuminate\Http\Request;
use App\Models\Etablissement;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EtablissementsExport;
use App\Imports\EtablissementsImport;

class EtablissementController extends Controller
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
        $etabs = DB::table('etablissements')
        ->where('id','like',"%$request->search%")
        ->orWhere('nom','like',"%$request->search%")
        ->paginate(25);
    }
    else
        $etabs = Etablissement::paginate(25);

        
    return view('etablissement.index', [
        'etabs' => $etabs,
        'title' => 'Laravel-Etablissements'
    ]);
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('etablissement.create',[
            'title'=>'Laravel-Ajouter-Etablissement'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required|unique:etablissements',
            'nom' => 'required',
            'commune' => 'required',
            'ref_type' => 'required',
            'nb_eleves' => 'required',
            'nb_classes' => 'required',
        ]);
        $etab = new Etablissement;
        $etab->id = $request->id;
        $etab->nom = $request->nom;
        $etab->commune = $request->commune;
        $etab->milieu = $request->milieu;
        $etab->type = $request->type;
        $etab->cycle = $request->cycle;
        $etab->ref_type = $request->ref_type;
        $etab->nb_eleves = $request->nb_eleves;
        $etab->nb_classes = $request->nb_classes;
        $etab->save();
        return to_route('etablissement.index')->with('success', "l'etablissement a été créé");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $etab = Etablissement::find($id);
        $materiels = DB::table('materiels')->where('etablissement_id',$id)->get();
        $internets = DB::table('internets')->where('etablissement_id',$id)->first();
        //  dd($materiels);
        return view('etablissement.show',[
            'etab'=> $etab,
            'materiels'=> $materiels,
            'internet'=> $internets,
            'title'=>'show etablissement'
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function export() 
    {
        return Excel::download(new EtablissementsExport, 'etablissements.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        $file = $request->file('file');

        Excel::import(new EtablissementsImport, $file);

        return redirect()->back()->with('success', 'Données importées avec succès!');
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'commune' => 'required',
            'ref_type' => 'required',
            'nb_eleves' => 'required',
            'nb_classes' => 'required',
        ]);
        $etab = Etablissement::findorFail($request->gresa);
        $etab->nom = $request->nom;
        $etab->commune = $request->commune;
        $etab->milieu = $request->milieu;
        $etab->type = $request->type;
        $etab->cycle = $request->cycle;
        $etab->ref_type = $request->ref_type;
        $etab->nb_eleves = $request->nb_eleves;
        $etab->nb_classes = $request->nb_classes;
        $etab->save();
        return back()->with('success', "l'etablissement a été mis à jour");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        Etablissement::findorFail($request->id)->delete();
        // autre methode
        // Post::destroy($id);
        return to_route('etablissement.index')->with('success', "l'etablissement a été supprimée");
    }
}
