<?php
namespace App\Http\Controllers;

use App\Models\Equipement;
use App\Models\Marque;
use App\Models\Modele;
use App\Models\Categorie;
use App\Models\Zone;
use App\Models\Etagere;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class EquipementController extends Controller
{
    public function index()
    {
        $equipements = Equipement::with('modele.marque', 'zone', 'etagere')
            ->latest()->paginate(20);
        return view('equipements.index', compact('equipements'));
    }

    public function create()
    {
        $zones     = Zone::all();
        $etageres  = Etagere::all();
        $marques   = Marque::orderBy('nom')->get();
        $categories = Categorie::orderBy('libelle')->get();
        return view('equipements.create', compact('zones', 'etageres', 'marques', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero_serie'   => 'required|string|unique:equipements,numero_serie',
            'marque'         => 'required|string',
            'categorie'      => 'required|string',
            'designation'    => 'required|string',
            'zone_id'        => 'required|exists:zones,id',
            'etagere_id'     => 'required|exists:etageres,id',
            'niveau_hauteur' => 'required|integer|min:1|max:10',
        ]);

        // Marque : récupère ou crée
        $marque = Marque::firstOrCreate(['nom' => trim($request->marque)]);

        // Catégorie : récupère ou crée
        $categorie = Categorie::firstOrCreate(['libelle' => trim($request->categorie)]);

        // Modèle : récupère ou crée
        $modele = Modele::firstOrCreate([
            'marque_id'    => $marque->id,
            'categorie_id' => $categorie->id,
            'designation'  => trim($request->designation),
        ]);

        // Créer l'équipement
        $equipement = Equipement::create([
            'modele_id'      => $modele->id,
            'numero_serie'   => $request->numero_serie,
            'zone_id'        => $request->zone_id,
            'etagere_id'     => $request->etagere_id,
            'niveau_hauteur' => $request->niveau_hauteur,
            'statut'         => 'En stock',
        ]);

        // QR Code
        $qrPath = 'qrcodes/eq-' . $equipement->id . '.svg';
        QrCode::format('svg')->size(200)->generate(
            route('equipements.show', $equipement),
            public_path($qrPath)
        );
        $equipement->update(['qr_code_path' => $qrPath]);

        return redirect()->route('equipements.index')
            ->with('success', 'Équipement enregistré avec succès.');
    }

    public function show(Equipement $equipement)
    {
        $equipement->load('modele.marque', 'modele.categorie', 'zone', 'etagere', 'diagnostics.technicien');
        return view('equipements.show', compact('equipement'));
    }

    public function edit(Equipement $equipement)
    {
        $zones    = Zone::all();
        $etageres = Etagere::where('zone_id', $equipement->zone_id)->get();
        return view('equipements.edit', compact('equipement', 'zones', 'etageres'));
    }

    public function update(Request $request, Equipement $equipement)
    {
        $request->validate([
            'zone_id'        => 'required|exists:zones,id',
            'etagere_id'     => 'required|exists:etageres,id',
            'niveau_hauteur' => 'required|integer|min:1|max:10',
            'statut'         => 'required|string',
        ]);
        $equipement->update($request->only('zone_id','etagere_id','niveau_hauteur','statut'));
        return redirect()->route('equipements.show', $equipement)
            ->with('success', 'Équipement mis à jour.');
    }

    public function pilon(Request $request, Equipement $equipement)
    {
        $request->validate(['password' => 'required']);
        if (!\Hash::check($request->password, auth()->user()->password)) {
            return back()->with('error', 'Mot de passe incorrect.');
        }
        $equipement->update([
            'statut' => 'Mis au pilon',
            'zone_id' => null, 'etagere_id' => null, 'niveau_hauteur' => null
        ]);
        return redirect()->route('equipements.index')->with('success', 'Équipement mis au pilon.');
    }
}
