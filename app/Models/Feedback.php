<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $primaryKey='feedbackid';
    protected $fillable=['bookingid','feedback','feedbackdate'];
    use HasFactory;

    public function booking()
    {
        return $this->belongsTo(Booking::class,'bookingid','bookingid');
    }
}
