<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model {
    protected $table = 'inventory';
    protected $fillable = ['warehouse_id', 'product_id', 'quantity', 'reserved_quantity'];

    public function warehouse() { return $this->belongsTo(Warehouse::class); }
    public function product() { return $this->belongsTo(Product::class); }
}
