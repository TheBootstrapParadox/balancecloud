<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Uuid;

class CurrentBalance extends Model
{
    public $incrementing = false;
    protected $fillable = ['account_id', 'amount', 'future_amount'];
    protected $hidden = ['id', 'created_at','updated_at','deleted_at'];
    protected $attributes = [
      'amount' => 0,
      'future_amount' => 0,
    ];

    // Set default uuid when creating a user
    public static function boot() {
       parent::boot();

       static::creating(function ($instance) {
          $instance->id = Uuid::generate()->string;
       });
    }
}
