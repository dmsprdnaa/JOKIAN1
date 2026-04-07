<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tender extends Model
{
    protected $fillable = [
        'title', 'description', 'budget', 'specifications', 'status', 
        'start_date', 'end_date', 'aanwijzing_start', 'aanwijzing_end', 
        'bidding_start', 'bidding_end', 'created_by'
    ];

    protected $casts = [
        'specifications' => 'array',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'aanwijzing_start' => 'datetime',
        'aanwijzing_end' => 'datetime',
        'bidding_start' => 'datetime',
        'bidding_end' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function activities()
    {
        return $this->hasMany(TenderActivity::class)->latest();
    }

    public function winner()
    {
        return $this->hasOne(TenderWinner::class);
    }

    public function biddings()
    {
        return $this->hasMany(Bidding::class, 'tender_id');
    }
}
