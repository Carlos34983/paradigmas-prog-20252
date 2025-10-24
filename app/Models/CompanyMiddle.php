<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyMiddle extends Model
{
    protected $fillable = ['name', 'license_active'];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}


