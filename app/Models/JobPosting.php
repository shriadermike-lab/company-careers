<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosting extends Model
{
    protected $fillable = [
        'department_id',
        'title',
        'slug',
        'description',
        'requirements',
        'location',
        'type',
        'status',
        'deadline',
    ];

    // تحويل حقل التاريخ تلقائياً لكائن تاريخ يسهل التعامل معه
    protected $casts = [
        'deadline' => 'date',
    ];

    // العلاقة: الوظيفة تنتمي لقسم واحد
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    // العلاقة: الوظيفة تستقبل عدة طلبات توظيف
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}