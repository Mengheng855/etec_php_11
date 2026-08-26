<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Brand extends Model {
    protected $table = 'tbl_brands';
    protected $fillable = ['brand_name', 'cate_id', 'user_id'];
    public function category() { 
        return $this->belongsTo(Category::class, 'cate_id');
    }
    public function user() { 
        return $this->belongsTo(User::class); 
    }
    public function products() {
        return $this->hasMany(Product::class, 'brand_id');
    }
}