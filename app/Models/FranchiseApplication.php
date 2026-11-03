<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseApplication extends Model
{
    protected $fillable = [
        'reference_no',
        'contact_name',
        'email',
        'phone',
        'company_name',
        'message',
        'status',
        'admin_notes',
    ];
}
