<?php

namespace App\Http\Controllers;

use App\Models\Salon;
use App\Models\Server;
use Illuminate\Http\Request;

class SalonController extends Controller
{
    /**
     * Affiche le formulaire de création d'un salon.
     */
    public function create(Server $server)
    {
        // Seul le propriétaire ou un administrateur peut créer un salon
        if ($server->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'Vous n\'êtes pas autorisé à créer un salon sur ce serveur.');
        }

        return view('salons.create', compact('server'));
    }

    /**
     * Enregistre un nouveau salon.
     */
    public function store(Request $request, Server $server)
    {
        // Vérification des permissions
        if ($server->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'Vous n\'êtes pas autorisé à créer un salon sur ce serveur.');
        }

        // Validation
        $validated = $request->validate([
            'nom_salon' => 'required|string|max:255',
        ]);

        // Création du salon directement pour ce serveur
        $server->salons()->create([
            'nom_salon' => $validated['nom_salon'],
        ]);

        return redirect()
            ->route('servers.show', $server->id)
            ->with('success', 'Salon créé avec succès !');
    }
}
