<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
    use HasFactory;
    protected $fillable = ['name','slug','description','short_description','price','old_price','stock','sku','image','images','category_id','brand','color','condition','is_active','is_featured','views','badge','rating','reviews_count'];
    protected $casts = ['images'=>'array','is_active'=>'boolean','is_featured'=>'boolean','price'=>'decimal:2','old_price'=>'decimal:2'];
    public function category() { return $this->belongsTo(Category::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function getDiscountPercentAttribute() {
        if ($this->old_price && $this->old_price > $this->price)
            return round((($this->old_price - $this->price) / $this->old_price) * 100);
        return null;
    }
    public function getImageUrlAttribute() {
        return $this->image ? asset('storage/'.$this->image) : asset('images/placeholder.png');
    }
    public function scopeActive($q) { return $q->where('is_active',true); }
    public function scopeFeatured($q) { return $q->where('is_featured',true); }
}
