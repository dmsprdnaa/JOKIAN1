<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'address',
        'contact',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function vendorDocuments() {
        return $this->hasMany(VendorDocument::class);
    }

    public function biddings() {
        return $this->hasMany(Bidding::class);
    }

    public function tenderParticipations() {
        return $this->hasMany(TenderParticipant::class);
    }

    public function winnerTenders() {
        return $this->hasMany(TenderWinner::class, 'user_id');
    }

    public function notifications() {
        return $this->hasMany(Notification::class)->latest();
    }

    public function getCompletenessAttribute() {
        $score = 0;
        if ($this->name) $score += 15;
        if ($this->email) $score += 15;
        if ($this->contact) $score += 5;
        if ($this->address) $score += 5;
        
        $docsCount = $this->vendorDocuments()->count();
        $score += min($docsCount, 3) * 20;

        return min($score, 100);
    }
}
