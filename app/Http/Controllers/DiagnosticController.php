<?php
namespace App\Http\Controllers;

use App\Models\Diagnostic;
use App\Models\Equipement;
use Illuminate\Http\Request;

class DiagnosticController extends Controller
{
    public function index()
    {
        $diagnostics = Diagnostic::with('equipement.modele.marque', 'technicien')
            ->latest()->paginate(20);
        return view('diagnostics.index', compact('diagnostics'));
    }

    public function create()
    {
        $equipement = null;
        if (request('equipement')) {
            $equipement = Equipement::findOrFail(request('equipement'));
        }
        $equipements = Equipement::with('modele.marque')->get();
        return view('diagnostics.create', compact('equipement', 'equipements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'equipement_id'     => 'required|exists:equipements,id',
            'niveau_defaillance' => 'required|integer|min:1|max:5',
            'observations'      => 'required|string',
        ]);

        Diagnostic::create([
            'equipement_id'     => $request->equipement_id,
            'technicien_id'     => auth()->id(),
            'niveau_defaillance' => $request->niveau_defaillance,
            'observations'      => $request->observations,
        ]);

        // Met à jour le statut de l'équipement
        $equipement = Equipement::find($request->equipement_id);
        if ($request->niveau_defaillance >= 3) {
            $equipement->update(['statut' => 'Donneur intact']);
        } else {
            $equipement->update(['statut' => 'En diagnostic']);
        }

        return redirect()->route('equipements.show', $request->equipement_id)
            ->with('success', 'Diagnostic enregistré.');
    }
}
