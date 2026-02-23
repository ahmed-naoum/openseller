<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Product extends Model {
    use HasUuids, SoftDeletes;
    protected $fillable = ['sku', 'name_ar', 'name_fr', 'description', 'category_id', 'base_cost_mad', 'retail_price_mad', 'is_customizable', 'min_production_days', 'is_active'];
    protected $casts = ['is_customizable' => 'boolean', 'is_active' => 'boolean', 'base_cost_mad' => 'decimal:2', 'retail_price_mad' => 'decimal:2'];

    public function category() { return $this->belongsTo(Category::class); }
    public function variants() { return $this->hasMany(ProductVariant::class); }
}
