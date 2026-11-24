<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    // الحقول المسموح بحفظها في قاعدة البيانات
    protected $fillable = ['name', 'slug'];

    // العلاقة: القسم الواحد يحتوي على عدة وظائف
    public function jobs(): HasMany
    {
        return $this->hasMany(JobPosting::class);
    }
}