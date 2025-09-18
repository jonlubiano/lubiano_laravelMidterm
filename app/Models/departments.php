<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;

class departments extends Model
{
    use HasFactory;

    protected $fillable = [
        'dept_name',
        'manager',
        
    ];
public function departments(): HasOne {

}
}
return $this->hasOne()
