<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    use HasFactory;

    protected $primaryKey = 'policy_id';

    protected $fillable = [
        'client_id',
        'type',
        'premium',
        'start_date',
        'end_date',
        'status',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id', 'client_id');
    }

    public function claims()
    {
        return $this->hasMany(Claim::class, 'policy_id', 'policy_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'policy_id', 'policy_id');
    }
}
