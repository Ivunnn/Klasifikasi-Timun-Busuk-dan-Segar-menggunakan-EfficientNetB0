<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CucumberInfo extends Model
{
    protected $fillable = [
        'type',
        'title',
        'description'
    ];
}
