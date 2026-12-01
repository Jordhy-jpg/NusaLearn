<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialStep extends Model
{
    /** @use HasFactory<\Database\Factories\MaterialStepFactory> */
    use HasFactory;

    protected $fillable = ['name', 'course_material_id'];
}
