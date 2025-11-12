<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leads extends Model
{
    protected $table ='leads';

    protected $fillable = [
        "Name",
        "Email",
        "Phone",
        "City",
        "Specific_area",
        "Stage",
        "remarks",
        "Status"
    ];

    public function city_name()
    {
        return $this->hasOne(City::class, 'id', 'City');
    }
}
