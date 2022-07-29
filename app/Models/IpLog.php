<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IpLog extends Model
{
  protected $fillable = [
    'path',
    'ip_id',
    'user_id',
    'user_agent_id',
    'referer'
  ];

  public function ipAddress() {
    return $this->belongsTo(IpAddress::class,'ip_id');
  }

  public function user() {
    return $this->belongsTo(User::class);
  }

  public function userAgent() {
    return $this->belongsTo(UserAgent::class);
  }
}