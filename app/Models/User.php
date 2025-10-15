<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'emp_code', 'first_name', 'last_name', 'emp_name', 'username',
        'email', 'designation_xid', 'designation', 'branch', 'practise', 'emp_status',
        'date_of_join', 'role',
    ];

    protected $casts = [
        'date_of_join' => 'date',
        'employee_id' => 'integer',
        'designation_xid' => 'integer',
    ];

    public function designationRelation()
    {
        return $this->belongsTo(Designation::class, 'designation_xid', 'designation_xid');
    }

    public function isAdministrator()
    {
        return $this->role === 'Administrator';
    }

    public static function getAvailableRoles()
    {
        return [
            'Administrator',
            'Management User',
            'HR Manager',
            'Recruitment Manager',
            'Recruiter',
            'Site HR',
        ];
    }
}



