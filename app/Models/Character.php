<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    protected $connection = 'characters';
    protected $table = 'characters';
    public $timestamps = false;
}
