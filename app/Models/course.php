<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class course extends Model
{
  use hashfactory;
  protected $primarykey='course_id';
  protected $fillable=[
    'course_name',
    'tenant_id',
    'teacher_id'
  ];
}
