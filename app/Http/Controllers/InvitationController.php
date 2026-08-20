<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    public function join($code)
    {
        // 1. Chercher l'invitation avec le code
        $invitation = Invitation::where('code', $code)->firstOrFail();

        // 2. Vérifier si l'utilisateur connecté est déjà dans le serveur
        $user = auth()->check() ? auth()->user() : null;

        if ($user && !$user->servers()->where('server_id', $invitation->server_id)->exists()) {
            $user->servers()->attach($invitation->server_id);
        }

        // 3. Rediriger vers le serveur
        return redirect()->route('servers.show', $invitation->server_id)
            ->with('success', 'Vous avez rejoint le serveur avec succès !');
    }

    public function store(Request $request, $serverId)
    {
        $user = auth()->user();

        $invitation = Invitation::create([
            'server_id' => $serverId,
            'user_id' => $user?->id,
            'code' => Str::random(10), // Génère un code aléatoire de 10 caractères
        ]);

        return back()->with('success', 'Lien d\'invitation créé avec succès !');
    }
}
