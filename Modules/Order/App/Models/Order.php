<?php

namespace Modules\Order\App\Models;

use App\Models\DeliveryMan;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Order\Database\factories\OrderFactory;
use Modules\Restaurant\Entities\Restaurant;

class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'restaurant_id',
        'order_type',
        'delivery_day',
        'delivery_charge',
        'vat',
        'total',
        'grand_total',
        'payment_method',
        'payment_status',
        'order_status',
        'is_guest',
        'delivery_address',
        'time_slot_id'
    ];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(UserAddress::class, 'address_id', 'id');
    }

    public function user(){
        return $this->belongsTo(User::class) ->withDefault([
            'name' => $this->orderAddress?->billing_name ?? 'Guest'
        ]);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function deliveryman(){
        return $this->belongsTo(DeliveryMan::class, 'delivery_man_id', 'id');
    }

    public function posShift(): BelongsTo
    {
        return $this->belongsTo(\Modules\POS\App\Models\PosShift::class, 'pos_shift_id', 'id');
    }
}
