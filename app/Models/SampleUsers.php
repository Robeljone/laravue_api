<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class SampleUsers extends Model
{
    protected $table ='sample_users';

    protected $fillable = [
        'user_name',
        'site_id',
        'status'
    ];
    protected $appends = ['check_append'];
}
