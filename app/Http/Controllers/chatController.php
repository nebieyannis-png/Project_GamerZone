<?php

namespace App\Http\Controllers;

use App\Models\Server;
use App\Models\Salon;
use App\Models\Message;
use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class chatController extends Controller
{
    public function store(Request $request, Server $server, Salon $salon)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        // Vérifier que le salon appartient bien au serveur
        if ($salon->server_id !== $server->id) {
            abort(404);
        }

        $message = Message::create([
            'content' => $request->input('content'),
            'user_id' => Auth::id(),
            'salon_id' => $salon->id,
        ]);

        // Charger l'utilisateur
        $message->load('user');

        // Envoyer le message en temps réel aux autres utilisateurs
        broadcast(new MessageSent($message))->toOthers();

        return redirect()->route('servers.show', [
            'server' => $server->id,
            'salonId' => $salon->id,
        ]);
    }
}