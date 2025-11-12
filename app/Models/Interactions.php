<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ActivityType;
use App\Models\Customer;
use App\Models\InteractionDetails;
class Interactions extends Model
{
    protected $table = 'interactions';

    protected $fillable = [
        'cus_id',
        'task_id',
        'cuid',
        'date_per',
        'status',
    ];

    public function cust_name()
    {
        return $this->hasOne(Customer::class, 'id', 'cus_id');
    }

    public function task_name()
    {
        return $this->hasOne(ActivityType::class, 'id', 'task_id');
    }

    public function details()
    {
        return $this->hasMany(InteractionDetails::class, 'int_id','id');
    }

}
