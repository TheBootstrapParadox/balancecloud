<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IpLog extends Model
{
  protected $fillable = ['path','ip','user_id'];
}
