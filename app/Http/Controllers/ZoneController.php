<?php
namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function index()
    {
        $zones = Zone::withCount('etageres')->latest()->paginate(15);
        return view('zones.index', compact('zones'));
    }

    public function create()
    {
        return view('zones.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle'     => 'required|string|unique:zones,libelle',
            'couleur_hex' => 'required|string',
            'description' => 'nullable|string',
        ]);
        Zone::create($request->only('libelle', 'couleur_hex', 'description'));
        return redirect()->route('zones.index')->with('success', 'Zone créée.');
    }

    public function edit(Zone $zone)
    {
        return view('zones.edit', compact('zone'));
    }

    public function update(Request $request, Zone $zone)
    {
        $request->validate([
            'libelle'     => 'required|string|unique:zones,libelle,'.$zone->id,
            'couleur_hex' => 'required|string',
            'description' => 'nullable|string',
        ]);
        $zone->update($request->only('libelle', 'couleur_hex', 'description'));
        return redirect()->route('zones.index')->with('success', 'Zone modifiée.');
    }

    public function destroy(Zone $zone)
    {
        $zone->delete();
        return redirect()->route('zones.index')->with('success', 'Zone supprimée.');
    }
    public function show(Zone $zone)
{
    $zone->load('etageres.equipements.modele.marque');
    return view('zones.show', compact('zone'));
}
}