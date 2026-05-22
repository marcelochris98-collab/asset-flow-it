<?php
namespace App\Http\Controllers;

use App\Models\Composant;
use App\Models\Equipement;
use App\Models\Zone;
use App\Models\Etagere;
use Illuminate\Http\Request;

class ComposantController extends Controller
{
    public function index()
    {
        $composants = Composant::with('source.modele.marque', 'zone', 'etagere')
            ->latest()->paginate(20);
        return view('composants.index', compact('composants'));
    }

    public function create()
    {
        $donneurs = Equipement::whereIn('statut', ['Donneur intact', 'Donneur partiel'])
            ->with('modele.marque')->get();
        $zones    = Zone::all();
        $etageres = Etagere::all();
        return view('composants.create', compact('donneurs', 'zones', 'etageres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'equipement_source_id' => 'required|exists:equipements,id',
            'type_composant'       => 'required|string',
            'format'               => 'required|string',
            'etat'                 => 'required|in:Bon,Moyen,Passable',
            'zone_id'              => 'required|exists:zones,id',
            'etagere_id'           => 'required|exists:etageres,id',
            'niveau_hauteur'       => 'required|integer|min:1|max:10',
        ]);

        Composant::create($request->all());

        // RG-03 : passer le donneur en "Donneur partiel"
        $equipement = Equipement::find($request->equipement_source_id);
        if ($equipement->statut === 'Donneur intact') {
            $equipement->update(['statut' => 'Donneur partiel']);
        }

        return redirect()->route('composants.index')
            ->with('success', 'Composant extrait et enregistré.');
    }

    public function show(Composant $composant)
    {
        $composant->load('source.modele.marque', 'zone', 'etagere');
        return view('composants.show', compact('composant'));
    }
}
