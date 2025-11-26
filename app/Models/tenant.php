<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class tenant extends Model
{
    use hashfactory;
    protected $primaryKey='tenant_id';
    protected $fillable=[
        'school_name',
        'school_address'
    ];
        
}
