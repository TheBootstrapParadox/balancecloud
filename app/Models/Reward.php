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
      'updated_at'
    ];

    // Relationships
    public function user() {
      return $this->belongsTo(User::class);
    }
}
