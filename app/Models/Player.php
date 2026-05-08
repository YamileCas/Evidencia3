<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Player extends Authenticatable
{
    use Notifiable;

    protected $table = 'players';

    protected $fillable = [
        'player_number',
        'name',
        'password',
        'role',
        'client_code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function historyb()
    {
        return $this->hasMany(Historyb::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isVentas()
    {
        return $this->role === 'ventas';
    }

    public function isRuta()
    {
        return $this->role === 'ruta';
    }

    public function isAlmacen()
    {
        return $this->role === 'almacen';
    }
}