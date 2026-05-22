<?php
namespace App\Http\Controllers;

use App\Models\Etagere;
use App\Models\Zone;
use Illuminate\Http\Request;

class EtagereController extends Controller
{
    public function index()
    {
        $etageres = Etagere::with('zone')->latest()->paginate(15);
        return view('etageres.index', compact('etageres'));
    }

    public function create()
    {
        $zones = Zone::all();
        return view('etageres.create', compact('zones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'zone_id'    => 'required|exists:zones,id',
            'libelle'    => 'required|string',
            'nb_niveaux' => 'required|integer|min:1|max:10',
        ]);
        Etagere::create($request->only('zone_id', 'libelle', 'nb_niveaux'));
        return redirect()->route('etageres.index')->with('success', 'Étagère créée.');
    }

    public function edit(Etagere $etagere)
    {
        $zones = Zone::all();
        return view('etageres.edit', compact('etagere', 'zones'));
    }

    public function update(Request $request, Etagere $etagere)
    {
        $request->validate([
            'zone_id'    => 'required|exists:zones,id',
            'libelle'    => 'required|string',
            'nb_niveaux' => 'required|integer|min:1|max:10',
        ]);
        $etagere->update($request->only('zone_id', 'libelle', 'nb_niveaux'));
        return redirect()->route('etageres.index')->with('success', 'Étagère modifiée.');
    }

    public function destroy(Etagere $etagere)
    {
        $etagere->delete();
        return redirect()->route('etageres.index')->with('success', 'Étagère supprimée.');
    }
}
