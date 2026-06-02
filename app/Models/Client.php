<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $primaryKey = 'client_id';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
    ];

    public function policies()
    {
        return $this->hasMany(Policy::class, 'client_id', 'client_id');
    }
}
