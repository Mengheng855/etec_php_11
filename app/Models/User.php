<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject {
    use HasFactory, Notifiable;
    protected $table = 'tbl_users';
    protected $fillable = ['name', 'email', 'password','role'];
    public function categories() {
        return $this->hasMany(Category::class);
    }
    public function brands() {
        return $this->hasMany(Brand::class);
    }
    public function products() {
        return $this->hasMany(Product::class);
    }
    public function logos() {
        return $this->hasMany(Logo::class);
    }
    public function banners() {
        return $this->hasMany(Banner::class);
    }
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }
    /**
     * Data we want inside JWT payload
     */
    public function getJWTCustomClaims()
    {
        return [
            'name'  => $this->name,
            'email' => $this->email,
            'role'  => $this->role,
        ];
    }
    public function refreshTokens()
    {
        return $this->hasMany(RefreshToken::class);
    }
}