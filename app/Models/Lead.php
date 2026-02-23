<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Lead extends Model {
    use HasUuids;
    protected $fillable = ['vendor_id', 'brand_id', 'import_batch_id', 'full_name', 'phone', 'whatsapp', 'city', 'address', 'status', 'assigned_agent_id', 'conversion_probability', 'notes', 'metadata'];
    protected $casts = ['metadata' => 'json', 'conversion_probability' => 'decimal:2'];

    public function vendor() { return $this->belongsTo(User::class, 'vendor_id'); }
    public function brand() { return $this->belongsTo(Brand::class); }
    public function agent() { return $this->belongsTo(User::class, 'assigned_agent_id'); }
}
