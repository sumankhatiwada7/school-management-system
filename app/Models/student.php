<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class student extends Model
{
    use hashfactory;
    protected $primaryKey='student_id';
    protected $fillable=[
        'full_name',
        'tenant_id',
        'grade'

    ] ;
}