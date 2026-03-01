<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryPartner extends Model
{
    protected $fillable = ['name', 'phone', 'vehicle_type', 'vehicle_number', 'status'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
