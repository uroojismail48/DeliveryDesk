<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class ParcelTracking extends Model
{
    protected $fillable = [
        'parcel_id', 'status', 'location', 'note', 'updated_by', 'lat', 'lng',
    ];
 
    public function parcel()
    {
        return $this->belongsTo(Parcel::class);
    }
}
 