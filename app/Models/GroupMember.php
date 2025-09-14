<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupMember extends Model
{
    protected $connection = 'characters';
    protected $table = 'group_member';
    public $timestamps = false;
}
