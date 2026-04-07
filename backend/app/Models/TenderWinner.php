<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenderWinner extends Model
{
    protected $fillable = ['tender_id', 'user_id', 'bidding_id', 'winning_amount', 'po_document_path', 'decided_at'];

    protected $casts = [
        'decided_at' => 'datetime',
    ];

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bidding()
    {
        return $this->belongsTo(Bidding::class);
    }
}
