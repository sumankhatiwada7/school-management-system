<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class enrollment extends Model
{
    use hashfactory;
    protected $primaryKey='enrollment_id';
    protected $fillable=[
        'full_name',
        'tenant_id',
        'course_id',
        'date',
    ] ;
}
