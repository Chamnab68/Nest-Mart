<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Order extends Model {
    use HasFactory;
    protected $fillable = ['user_id','order_number','first_name','last_name','email','phone','address','city','total','payment_method','status','notes','shipped_at','delivered_at'];
    protected $casts = ['shipped_at'=>'datetime','delivered_at'=>'datetime','total'=>'decimal:2'];
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function getStatusBadgeAttribute() {
        $map = ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger'];
        $cls = $map[$this->status] ?? 'secondary';
        return '<span class="badge bg-'.$cls.'">'.ucfirst($this->status).'</span>';
    }
}
