<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model {
    protected $fillable = ['wallet_id', 'order_id', 'type', 'amount_mad', 'balance_after_mad', 'description'];
    protected $casts = ['amount_mad' => 'decimal:2', 'balance_after_mad' => 'decimal:2'];

    public function wallet() { return $this->belongsTo(Wallet::class); }
    public function order() { return $this->belongsTo(Order::class); }
}
