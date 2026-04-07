<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bidding extends Model
{
    protected $fillable = ['tender_id', 'user_id', 'bid_amount', 'description', 'bidded_at'];

    protected $casts = [
        'bidded_at' => 'datetime',
    ];

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
