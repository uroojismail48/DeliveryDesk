<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class DeliveryCharge extends Model
{
    protected $fillable = [
        'from_city', 'to_city', 'delivery_type', 'base_rate', 'per_kg_rate', 'fragile_surcharge', 'is_active',
    ];
 
    protected $casts = [
        'is_active'         => 'boolean',
        'base_rate'         => 'decimal:2',
        'per_kg_rate'       => 'decimal:2',
        'fragile_surcharge' => 'decimal:2',
    ];
}
 