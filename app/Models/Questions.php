<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Questions extends Model
{
    protected $table='forms_questions';
    protected $fillable = ['form_id', 'name', 'type', 'options'];

    protected $casts = [
        'options' => 'array', // 👈 automatically converts JSON <-> array
    ];
}
