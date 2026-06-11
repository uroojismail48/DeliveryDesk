<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
 
class Parcel extends Model
{
    use HasFactory;
 
    protected $fillable = [
        'tracking_id', 'user_id',
        'sender_name', 'sender_phone', 'pickup_address', 'pickup_city', 'pickup_lat', 'pickup_lng',
        'receiver_name', 'receiver_phone', 'delivery_address', 'delivery_city', 'delivery_lat', 'delivery_lng',
        'parcel_type', 'weight', 'length', 'width', 'height', 'description', 'is_fragile',
        'delivery_type', 'base_charge', 'weight_charge', 'type_surcharge', 'total_charge',
        'payment_method', 'payment_status', 'status',
        'cancellation_reason', 'estimated_delivery', 'delivered_at',
    ];
 
    protected $casts = [
        'is_fragile'          => 'boolean',
        'estimated_delivery'  => 'datetime',
        'delivered_at'        => 'datetime',
        'weight'              => 'decimal:2',
        'total_charge'        => 'decimal:2',
    ];
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
    public function trackings()
    {
        return $this->hasMany(ParcelTracking::class)->orderBy('created_at', 'desc');
    }
 
    public function latestTracking()
    {
        return $this->hasOne(ParcelTracking::class)->latestOfMany();
    }
 
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
 
    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
 
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending'            => '<span class="badge bg-warning">Pending</span>',
            'confirmed'          => '<span class="badge bg-info">Confirmed</span>',
            'picked_up'          => '<span class="badge bg-primary">Picked Up</span>',
            'in_transit'         => '<span class="badge bg-primary">In Transit</span>',
            'out_for_delivery'   => '<span class="badge bg-success">Out for Delivery</span>',
            'delivered'          => '<span class="badge bg-success">Delivered</span>',
            'cancelled'          => '<span class="badge bg-danger">Cancelled</span>',
            'returned'           => '<span class="badge bg-secondary">Returned</span>',
            default              => '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>',
        };
    }
 
    public function getDeliveryTypeLabelAttribute(): string
    {
        return match ($this->delivery_type) {
            'normal'   => 'Normal (3-5 days)',
            'express'  => 'Express (1-2 days)',
            'same_day' => 'Same Day',
            default    => $this->delivery_type,
        };
    }
 
    public function getParcelTypeLabelAttribute(): string
    {
        return ucfirst(str_replace('_', ' ', $this->parcel_type));
    }
 
   
    public function getProgressPercentAttribute(): int
    {
        return match ($this->status) {
            'pending'          => 10,
            'confirmed'        => 25,
            'picked_up'        => 40,
            'in_transit'       => 60,
            'out_for_delivery' => 80,
            'delivered'        => 100,
            default            => 0,
        };
    }
 

    protected static function boot()
    {
        parent::boot();
 
        static::creating(function ($parcel) {
            $parcel->tracking_id = 'CS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        });
    }
}
 