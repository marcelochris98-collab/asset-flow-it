<?php
namespace App\Http\Controllers;

use App\Models\Equipement;
use App\Models\Composant;
use App\Models\Zone;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'       => Equipement::count(),
            'en_stock'    => Equipement::where('statut', 'En stock')->count(),
            'donneurs'    => Equipement::whereIn('statut', ['Donneur intact','Donneur partiel'])->count(),
            'repares'     => Equipement::where('statut', 'Réparé')->count(),
            'au_pilon'    => Equipement::where('statut', 'Mis au pilon')->count(),
            'composants'  => Composant::where('statut', 'Disponible')->count(),
            'zones'       => Zone::count(),
        ];

        return view('dashboard.index', compact('stats'));
    }
}
