<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use HasFactory, Notifiable;
    protected $table = 'tbl_users';
    protected $fillable = ['name', 'email', 'password'];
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
}