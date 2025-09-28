<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use illuminate\Database\Eloquent\SoftDeletes;
class Like extends Model
{
    use SoftDeletes;
    protected $fillable = ['user_id','post_id'];
}
