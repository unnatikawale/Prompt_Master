<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrompterPayment extends Model
{
    protected $table = 'prompterpayments';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'amount',
        'order_id',
        'razorpay_payment_id',
        'status',
        'payment_date'
    ];

    protected $casts = [
        'payment_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'id';
    }
}
