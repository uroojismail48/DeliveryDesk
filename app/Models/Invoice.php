<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class Invoice extends Model
{
    protected $fillable = [
        'parcel_id', 'user_id', 'invoice_number', 'subtotal', 'tax', 'total', 'pdf_path',
    ];
 
    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax'      => 'decimal:2',
        'total'    => 'decimal:2',
    ];
 
    public function parcel() { return $this->belongsTo(Parcel::class); }
    public function user()   { return $this->belongsTo(User::class); }
 
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($invoice) {
            $count = static::count() + 1;
            $invoice->invoice_number = 'INV-' . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        });
    }
}
 