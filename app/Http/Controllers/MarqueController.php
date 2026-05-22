<?php
namespace App\Http\Controllers;

use App\Models\Marque;
use Illuminate\Http\Request;

class MarqueController extends Controller
{
    public function index()
    {
        $marques = Marque::withCount('modeles')->latest()->paginate(15);
        return view('marques.index', compact('marques'));
    }

    public function create()
    {
        return view('marques.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|unique:marques,nom|max:100',
        ]);
        Marque::create($request->only('nom', 'logo_url'));
        return redirect()->route('marques.index')->with('success', 'Marque ajoutée avec succès.');
    }

    public function edit(Marque $marque)
    {
        return view('marques.edit', compact('marque'));
    }

    public function update(Request $request, Marque $marque)
    {
        $request->validate([
            'nom' => 'required|string|unique:marques,nom,'.$marque->id.'|max:100',
        ]);
        $marque->update($request->only('nom', 'logo_url'));
        return redirect()->route('marques.index')->with('success', 'Marque modifiée.');
    }

    public function destroy(Marque $marque)
    {
        $marque->delete();
        return redirect()->route('marques.index')->with('success', 'Marque supprimée.');
    }
}
