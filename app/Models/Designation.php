<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    use HasFactory;

    protected $fillable = ['designation_xid', 'designation'];

    protected $casts = [
        'designation_xid' => 'integer',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'designation_xid', 'designation_xid');
    }
}



