<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Wallet extends Model {
    use HasUuids;
    protected $fillable = ['user_id', 'balance_mad', 'total_earned_mad', 'total_withdrawn_mad'];
}
