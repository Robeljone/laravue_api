<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ActivityType;
class TaskForms extends Model
{
    protected $table = 'task_forms';

    protected $fillable = [
        'task_id',
        'name',
        'status',
    ];
        public function form_name(): HasOne
        {
            return $this->hasOne(ActivityType::class, 'id', 'task_id');
        }
    
}
