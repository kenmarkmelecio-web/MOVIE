<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentInfo extends Model
{
    protected $fillable = [
        'name',
        'id_2x2',
        'birthdate',
        'email',
        'image',
    ];
}
