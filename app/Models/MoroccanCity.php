<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MoroccanCity extends Model {
    protected $fillable = ['name_ar', 'name_fr', 'name_en', 'region', 'is_major'];
    protected $casts = ['is_major' => 'boolean'];
}
