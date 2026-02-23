<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Order extends Model {
    use HasUuids, SoftDeletes;
    protected $fillable = ['order_number', 'vendor_id', 'brand_id', 'lead_id', 'customer_name', 'customer_phone', 'customer_city', 'customer_address', 'total_amount_mad', 'vendor_earning_mad', 'platform_fee_mad', 'status', 'payment_method'];
    protected $casts = ['total_amount_mad' => 'decimal:2', 'vendor_earning_mad' => 'decimal:2', 'platform_fee_mad' => 'decimal:2'];

    public function vendor() { return $this->belongsTo(User::class, 'vendor_id'); }
    public function brand() { return $this->belongsTo(Brand::class); }
    public function lead() { return $this->belongsTo(Lead::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
}
