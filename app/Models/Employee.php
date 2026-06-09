<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $casts = [
        'joining_date' => 'date',
    ];

    protected $fillable = [
        'employee_code',
        'full_name',
        'department_id',
        'manager_id',
        'joining_date',
        'email',
        'phone_number',
        'address'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function manager()
    {
        return $this->belongsTo(Manager::class);
    }
}
