<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salon extends Model
{
    use HasFactory;

    protected $fillable = [
        'server_id',
        'nom_salon',
    ];

    // Relation avec le serveur
    public function server()
    {
        return $this->belongsTo(Server::class);
    }

    // Relation avec les messages
    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}