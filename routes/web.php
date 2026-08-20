<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServerController;
use App\Http\Controllers\SalonController;
use App\Http\Controllers\chatController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| ACCUEIL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    return view('welcome');

});



/*
|--------------------------------------------------------------------------
| UTILISATEURS CONNECTÉS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/dashboard',
        [ServerController::class, 'index']
    )->name('dashboard');



    /*
    |--------------------------------------------------------------------------
    | SERVEURS
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/servers/create',
        [ServerController::class, 'create']
    )->name('servers.create');


    Route::post(
        '/servers',
        [ServerController::class, 'store']
    )->name('servers.store');


    /*
    | IMPORTANT :
    | La route JOIN doit être placée avant
    | la route show du serveur.
    */

    Route::post(
        '/servers/{server}/join',
        [ServerController::class, 'join']
    )->name('servers.join');


    /*
    | Afficher un serveur
    */

    Route::get(
        '/servers/{server}/{salonId?}',
        [ServerController::class, 'show']
    )->name('servers.show');


    /*
    | Suppression serveur
    */

    Route::delete(
        '/servers/{server}',
        [ServerController::class, 'destroy']
    )->name('servers.destroy');



    /*
    |--------------------------------------------------------------------------
    | SALONS
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/servers/{server}/salons/create',
        [SalonController::class, 'create']
    )->name('salons.create');


    Route::post(
        '/servers/{server}/salons',
        [SalonController::class, 'store']
    )->name('salons.store');



    /*
    |--------------------------------------------------------------------------
    | MESSAGES
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/servers/{server}/salons/{salon}/messages',
        [chatController::class, 'store']
    )->name('messages.store');



    /*
    |--------------------------------------------------------------------------
    | ADMINISTRATION
    |--------------------------------------------------------------------------
    */

    Route::patch(
        '/admin/users/{user}/role',
        [AdminController::class, 'updateRole']
    )->name('admin.users.updateRole');


    Route::delete(
        '/admin/servers/{server}',
        [AdminController::class, 'deleteServer']
    )->name('admin.servers.delete');



    /*
    |--------------------------------------------------------------------------
    | PROFIL
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');


    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');


    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');

});



/*
|--------------------------------------------------------------------------
| INVITATIONS
|--------------------------------------------------------------------------
*/

Route::get(
    '/invite/{code}',
    [InvitationController::class, 'join']
)->middleware('auth')
 ->name('invite.join');


Route::post(
    '/servers/{server}/invite',
    [InvitationController::class, 'store']
)->middleware('auth')
 ->name('invitations.store');



/*
|--------------------------------------------------------------------------
| AUTHENTIFICATION
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';