<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historyb extends Model
{
    protected $table = 'historyb';

    protected $fillable = [
        'player_id',
        'order_id',
        'purchase_date',
    ];

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
