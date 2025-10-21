<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
