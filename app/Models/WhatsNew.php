<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsNew extends Model
{
  protected $table = "whats_new";
  protected $hidden = ["id","deleted_at"];
  protected $fillable = ['version','version_type','updates'];
}
