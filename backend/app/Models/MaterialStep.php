<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialStep extends Model
{
    /** @use HasFactory<\Database\Factories\MaterialStepFactory> */
    use HasFactory;

    protected $fillable = ['name', 'course_material_id'];

    public function courseMaterial(): BelongsTo
    {
        return $this->belongsTo(CourseMaterial::class);
    }
}
