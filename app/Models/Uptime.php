<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Uptime extends Model
{
    protected $connection = 'auth';
    protected $table = 'uptime';
    public $timestamps = false;
}
