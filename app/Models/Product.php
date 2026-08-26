<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
    protected $table = 'tbl_product';
    protected $fillable = ['pro_name', 'qty', 'price', 'cate_id', 'brand_id', 'description', 'user_id', 'image'];
    public function category() {
        return $this->belongsTo(Category::class, 'cate_id');
    }
    public function brand() {
        return $this->belongsTo(Brand::class, 'brand_id'); 
    }
    public function user() {
        return $this->belongsTo(User::class); 
    }
}