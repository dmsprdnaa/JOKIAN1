<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenderParticipant extends Model
{
    protected $fillable = ['tender_id', 'user_id', 'registered_at'];

    protected $casts = [
        'registered_at' => 'datetime',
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
