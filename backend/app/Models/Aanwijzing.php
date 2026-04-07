<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aanwijzing extends Model
{
    protected $fillable = ['tender_id', 'title', 'description', 'file_path'];

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }
}
