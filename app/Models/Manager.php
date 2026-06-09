<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manager extends Model
{
    protected $fillable = [
        'manager_name',
        'email',
        'phone_number'
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}