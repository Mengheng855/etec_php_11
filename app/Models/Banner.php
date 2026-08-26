<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Banner extends Model {
    protected $table = 'tbl_banner';
    protected $fillable = ['image', 'title', 'description', 'user_id'];
    public function user() {
        return $this->belongsTo(User::class);
    }
}