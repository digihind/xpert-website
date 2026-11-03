<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class JobApplication extends Model
{
    protected $fillable = [
        'reference_no',
        'career_opening_id',
        'position_title',
        'contact_name',
        'email',
        'phone',
        'message',
        'resume_path',
        'resume_original_name',
        'status',
        'admin_notes',
    ];

    public function opening(): BelongsTo
    {
        return $this->belongsTo(CareerOpening::class, 'career_opening_id');
    }

    public function resumeExists(): bool
    {
        return filled($this->resume_path) && Storage::disk('local')->exists($this->resume_path);
    }
}
