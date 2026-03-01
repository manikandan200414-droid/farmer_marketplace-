<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'type', 'status', 'email', 'phone', 'address', 'total_spent', 'verification_notes', 'verified_at'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
