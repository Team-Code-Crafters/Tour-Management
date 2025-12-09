<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{


    protected $primaryKey='bookingid';
    protected $fillable=['packageid','customerid','tourdate','bookingdate','numberofpersons','status','remark','totalamount'];


    public function package()
    {
        return $this->belongsTo(Package::class,'packageid','packageid');
    }


    public function customer()
    {
        return $this->belongsTo(Customer::class,'customerid','customerid');
    }




    use HasFactory;
}
