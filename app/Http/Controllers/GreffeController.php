<?php
namespace App\Http\Controllers;

use App\Models\Greffe;
use App\Models\Composant;
use App\Models\Equipement;
use Illuminate\Http\Request;

class GreffeController extends Controller
{
    public function index()
    {
        $greffes = Greffe::with('composant', 'receveur.modele.marque', 'technicien')
            ->latest()->paginate(20);
        return view('greffes.index', compact('greffes'));
    }

    public function create()
    {
        $composants = Composant::where('statut', 'Disponible')->with('source.modele.marque')->get();
        $receveurs  = Equipement::whereIn('statut', ['Receveur en attente', 'En réparation', 'En stock'])
            ->with('modele.marque')->get();
        return view('greffes.create', compact('composants', 'receveurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'composant_id'          => 'required|exists:composants,id',
            'equipement_receveur_id' => 'required|exists:equipements,id',
            'notes'                 => 'nullable|string',
        ]);

        Greffe::create([
            'composant_id'           => $request->composant_id,
            'equipement_receveur_id' => $request->equipement_receveur_id,
            'technicien_id'          => auth()->id(),
            'notes'                  => $request->notes,
        ]);

        // Marquer le composant comme utilisé
        Composant::find($request->composant_id)->update(['statut' => 'Utilisé']);

        // Mettre le receveur en réparation
        Equipement::find($request->equipement_receveur_id)->update(['statut' => 'En réparation']);

        return redirect()->route('greffes.index')->with('success', 'Greffe enregistrée avec succès.');
    }
}
