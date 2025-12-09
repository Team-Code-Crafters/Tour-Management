<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $primaryKey='packageid';
    protected $fillable=['packagename','locationid','categoryid','noofpersons','amount','description','destination','food','stay','packageimage'];
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(Category::class, 'categoryid', 'categoryid');
    }

    public function location()
    {
        return $this->belongsTo(Location::class,'locationid','locationid');
    }
}
