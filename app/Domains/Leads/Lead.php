<?php

namespace App\Domains\Leads;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'email',
        'phone',
        'address',
        'monthly_energy_bill',
        'roof_type',
        'status',
        'notes',
    ];
}
