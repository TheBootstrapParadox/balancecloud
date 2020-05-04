<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Uuid;


class TransactionRepeat extends Model
{
  public $incrementing = false;
  // Set default uuid when creating a user
  public static function boot() {
     parent::boot();

     static::creating(function ($instance) {
        $instance->id = Uuid::generate()->string;
     });
  }
}
