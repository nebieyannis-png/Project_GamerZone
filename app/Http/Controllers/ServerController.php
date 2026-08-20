<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Server;
use Illuminate\Http\Request;

class ServerController extends Controller
{
    /**
     * Dashboard
     */
    public function index()
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | SERVEURS DE L'UTILISATEUR
        |--------------------------------------------------------------------------
        */

        $servers = $user->servers()
            ->with('user')
            ->latest()
            ->get();


        /*
        |--------------------------------------------------------------------------
        | TOUS LES SERVEURS
        |--------------------------------------------------------------------------
        |
        | Cette liste permet aux utilisateurs de découvrir
        | les serveurs créés par d'autres utilisateurs.
        |
        */

        $allServers = Server::with('user')
            ->latest()
            ->get();


        /*
        |--------------------------------------------------------------------------
        | UTILISATEURS
        |--------------------------------------------------------------------------
        |
        | Utilisé par le panneau d'administration.
        |
        */

        $users = User::all();


        return view('dashboard', compact(
            'servers',
            'allServers',
            'users'
        ));
    }


    /**
     * Formulaire de création d'un serveur
     */
    public function create()
    {
        return view('servers.create');
    }


    /**
     * Créer un serveur
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',

            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);


        /*
        |--------------------------------------------------------------------------
        | IMAGE
        |--------------------------------------------------------------------------
        */

        $imagePath = null;


        if ($request->hasFile('image')) {

            $imagePath = $request
                ->file('image')
                ->store('servers', 'public');
        }


        /*
        |--------------------------------------------------------------------------
        | SERVEUR
        |--------------------------------------------------------------------------
        */

        $server = Server::create([
            'name' => $request->name,
            'image' => $imagePath,
            'user_id' => auth()->id(),
        ]);


        /*
        |--------------------------------------------------------------------------
        | SALON GÉNÉRAL
        |--------------------------------------------------------------------------
        */

        $server->salons()->create([
            'nom_salon' => 'général',
        ]);


        /*
        |--------------------------------------------------------------------------
        | AJOUTER LE CRÉATEUR COMME MEMBRE
        |--------------------------------------------------------------------------
        */

        $server->users()->syncWithoutDetaching([
            auth()->id(),
        ]);


        return redirect()
            ->route('servers.show', $server->id)
            ->with('success', 'Serveur créé avec succès !');
    }


    /**
     * Rejoindre un serveur
     */
    public function join(Server $server)
    {
        $user = auth()->user();


        /*
        |--------------------------------------------------------------------------
        | VÉRIFIER SI DÉJÀ MEMBRE
        |--------------------------------------------------------------------------
        */

        $alreadyMember = $user->servers()
            ->where('server_id', $server->id)
            ->exists();


        if ($alreadyMember) {

            return redirect()
                ->route('servers.show', $server->id)
                ->with('info', 'Tu es déjà membre de ce serveur.');
        }


        /*
        |--------------------------------------------------------------------------
        | AJOUTER L'UTILISATEUR
        |--------------------------------------------------------------------------
        */

        $user->servers()->attach($server->id);


        return redirect()
            ->route('servers.show', $server->id)
            ->with('success', 'Tu as rejoint le serveur !');
    }


    /**
     * Afficher un serveur
     */
    public function show($serverId, $salonId = null)
    {
        $server = Server::with('salons')
            ->findOrFail($serverId);


        $user = auth()->user();


        /*
        |--------------------------------------------------------------------------
        | VÉRIFIER L'ACCÈS
        |--------------------------------------------------------------------------
        |
        | Le propriétaire, l'administrateur ou un membre
        | peut accéder au serveur.
        |
        */

        $isOwner = $server->user_id === $user->id;

        $isAdmin = $user->role === 'admin';

        $isMember = $user->servers()
            ->where('server_id', $server->id)
            ->exists();


        if (!$isOwner && !$isAdmin && !$isMember) {

            return redirect()
                ->route('dashboard')
                ->with(
                    'error',
                    'Tu dois rejoindre ce serveur avant de pouvoir y accéder.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | SALONS
        |--------------------------------------------------------------------------
        */

        $salons = $server->salons;


        $currentSalon = null;

        $messages = collect();


        /*
        |--------------------------------------------------------------------------
        | SALON ACTUEL
        |--------------------------------------------------------------------------
        */

        if ($salons->isNotEmpty()) {


            if ($salonId) {

                $currentSalon = $server
                    ->salons()
                    ->where('id', $salonId)
                    ->firstOrFail();
            } else {

                $currentSalon = $salons->first();
            }


            /*
            |--------------------------------------------------------------------------
            | MESSAGES
            |--------------------------------------------------------------------------
            */

            $messages = $currentSalon
                ->messages()
                ->with('user')
                ->latest()
                ->get()
                ->reverse();
        }


        return view(
            'servers.show',
            compact(
                'server',
                'salons',
                'currentSalon',
                'messages'
            )
        );
    }


    /**
     * Supprimer un serveur
     *
     * Cette méthode est conservée pour ton système existant.
     */
    public function destroy(Server $server)
    {
        if (auth()->user()->role !== 'admin') {

            abort(
                403,
                'Accès non autorisé.'
            );
        }


        $server->delete();


        return redirect()
            ->route('dashboard')
            ->with(
                'success',
                'Serveur supprimé avec succès.'
            );
    }


    /**
     * Modifier le rôle d'un utilisateur
     */
    public function updateRole(
        Request $request,
        $id
    ) {

        if (auth()->user()->role !== 'admin') {

            abort(
                403,
                'Accès non autorisé.'
            );
        }


        $request->validate([
            'role' => 'required|in:admin,creator,member',
        ]);


        $user = User::findOrFail($id);


        $user->role = $request->role;

        $user->save();


        return redirect()
            ->route('dashboard')
            ->with(
                'success',
                'Rôle mis à jour avec succès !'
            );
    }
}
