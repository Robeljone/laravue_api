<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\City;
class Customer extends Model
{
    protected $table ='customers';

    protected $fillable = [
        "Name",
        "Email",
        "Phone",
        "City",
        "Specific_area",
        "latitude",
        "longitude",
        "Status"
    ];

    public function city_name()
    {
        return $this->hasOne(City::class, 'id', 'City');
    }
}
