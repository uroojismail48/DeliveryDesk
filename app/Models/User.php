<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
 
class User extends Authenticatable
{
    use HasFactory, Notifiable;
 
    protected $fillable = [
        'name', 'email', 'password', 'phone', 'cnic',
        'profile_photo', 'role', 'is_active', 'city', 'address',
    ];
 
    protected $hidden = ['password', 'remember_token'];
 
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];
 

    public function parcels()
    {
        return $this->hasMany(Parcel::class);
    }
 
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
 
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
 
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
 
   
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
 
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }
 
    public function unreadNotificationsCount(): int
    {
        return $this->notifications()->where('is_read', false)->count();
    }
 
    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->profile_photo) {
            return asset('storage/' . $this->profile_photo);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=4f46e5&color=fff';
    }
}
 