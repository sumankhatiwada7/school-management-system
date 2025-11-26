<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class teacher extends Model
{
    use Hasfactory;
    protected $primaryKey='teacher_id';
    protected $fillable=[
        'full_name',
        'tenant_id',
        'subject'
    ] ;
}
