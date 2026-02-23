<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Brand extends Model {
    use HasUuids, SoftDeletes;
    protected $fillable = ['vendor_id', 'name', 'slug', 'logo_url', 'primary_color', 'secondary_color', 'slogan', 'description', 'design_settings', 'is_approved', 'approved_at', 'approved_by', 'status'];
    protected $casts = ['design_settings' => 'json', 'is_approved' => 'boolean', 'approved_at' => 'datetime'];

    public function vendor() { return $this->belongsTo(User::class, 'vendor_id'); }
    public function bankAccounts() { return $this->hasMany(BrandBankAccount::class); }
}
