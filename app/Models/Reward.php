<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    protected $fillable = [
      'user_id',
      'payload',
    ];

    protected $hidden = [
      'created_at',
      'updated_at'
    ];

    protected $casts = [
      'payload' => 'array'
    ];

    protected $appends = [
      'expires_at'
    ];

    // Computed
    public function getExpiresAtAttribute() {
      return $this->created_at->addWeek();
    }

    // Relationships
    public function user() {
      return $this->belongsTo(User::class);
    }
}
