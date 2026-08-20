<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Server;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function updateRole(Request $request, User $user)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Accès non autorisé.');
        }

        $request->validate([
            'role' => 'required|in:admin,creator,member',
        ]);

        $user->role = $request->role;
        $user->save();

        return back();
    }

    public function deleteServer(Request $request, Server $server)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Accès non autorisé.');
        }

        $server->delete();

        return back()->with('success', 'Serveur supprimé avec succès.');
    }
}