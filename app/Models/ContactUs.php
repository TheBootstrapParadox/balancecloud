<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Uuid;

class ContactUs extends Model
{

  protected $table = 'contact_us';

  protected $visible = [
    'name', 'email', 'subject', 'message'
  ];

  protected $fillable = [
    'name', 'user_id', 'email', 'subject', 'message', 'meta'
  ];

  protected $casts = [
    'meta' => 'array',
  ];

  // Set default uuid when creating a Contact entry
  public static function boot()
  {
    parent::boot();

    static::creating(function ($instance) {
      $instance->id = Uuid::generate()->string;
    });
  }
  public function getMetadataAttribute()
  {
    // This is to handle the differences between prod and dev
    // where dev properly casts our data but prod does not
    if (is_string($this->meta)) {
      return json_decode($this->meta, true);
    } else {
      return $this->meta;
    }
  }
}
