<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Interactions;
use App\Models\TaskForms;

class InteractionDetails extends Model
{
    protected $table = 'interaction_details';

    protected $fillable = [
        'int_id',
        'form_id',
        'question',
        'answer',
        'cuid',
    ];

    public function form_name()
    {
        return $this->hasOne(TaskForms::class, 'id', 'form_id');
    }
}
