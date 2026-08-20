<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'server_id',
        'user_id',
        'code',
    ];

    // L'invitation appartient à un serveur
    public function server()
    {
        return $this->belongsTo(Server::class);
    }

    // L'invitation a été créée par un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}