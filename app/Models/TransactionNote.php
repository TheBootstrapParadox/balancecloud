<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Uuid;

class TransactionNote extends Model
{
  public $incrementing = false;
  protected $fillable = ['transaction_id', 'note'];
  protected $hidden = ['transaction_id','created_at','updated_at','deleted_at'];
  protected $attributes = [
    'note' => '',
  ];

  // Set default uuid when creating a user
  public static function boot() {
     parent::boot();

     static::creating(function ($instance) {
        $instance->id = Uuid::generate()->string;
     });
  }

  // Relationships
}
