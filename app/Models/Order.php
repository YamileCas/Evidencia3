<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'order_number',
        'player_id',
        'client',
        'date',
        'rfc',
        'address',
        'status',
    ];

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function historyb()
    {
        return $this->hasMany(Historyb::class);
    }
}
