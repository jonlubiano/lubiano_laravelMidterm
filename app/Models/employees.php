<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class employees extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'deptartment_id'
        
    ];
    public function employees(): HasMany {
}
}
return $this->hasMany();