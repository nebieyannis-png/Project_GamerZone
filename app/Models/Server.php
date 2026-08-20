<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Server extends Model
{
    protected $fillable = ['name', 'image', 'user_id'];

    // Relation avec le propriétaire du serveur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relation Many-to-Many avec les membres du serveur
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    // Relation One-to-Many avec les salons du serveur (nécessaire pour $server->salons)
    public function salons()
    {
        return $this->hasMany(Salon::class);
    }

    // Relation : Un serveur possède plusieurs invitations
    public function invitations()
    {
        return $this->hasMany(Invitation::class);
    }
}