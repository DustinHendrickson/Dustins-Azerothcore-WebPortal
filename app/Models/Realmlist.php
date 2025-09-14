<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Realmlist extends Model
{
    protected $connection = 'auth';
    protected $table = 'realmlist';
    public $timestamps = false;
}
