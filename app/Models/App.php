<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class App extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'category',
        'version',
        'download_url',
        'download_source',
        'icon_url',
        'screenshots',
        'license_info',
        'size_mb',
        'status',
        'rejection_reason',
        'moderated_by',
        'moderated_at',
        'download_count',
    ];

    protected $hidden = [];

    protected $casts = [
        'screenshots' => 'array',
        'moderated_at' => 'datetime',
        'download_count' => 'integer',
        'size_mb' => 'integer',
    ];

    // PENTING: JANGAN pakai : int pada accessor size_mb-related (i386 safety)
    public function getSizeMbDisplayAttribute()
    {
        if (! $this->size_mb) {
            return null;
        }
        if ($this->size_mb >= 1024) {
            return round($this->size_mb / 1024, 2) . ' GB';
        }
        return $this->size_mb . ' MB';
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'apk' => 'Android (APK)',
            'exe' => 'Windows (EXE)',
            'zip' => 'Arsip (ZIP)',
            default => 'Lainnya',
        };
    }

    public function getCategoryShortAttribute(): string
    {
        return match ($this->category) {
            'apk' => 'APK',
            'exe' => 'EXE',
            'zip' => 'ZIP',
            default => 'APP',
        };
    }

    public function getIconGradientAttribute(): array
    {
        $palettes = [
            ['#ea580c', '#f97316'],
            ['#2563eb', '#3b82f6'],
            ['#059669', '#10b981'],
            ['#7c3aed', '#8b5cf6'],
            ['#db2777', '#ec4899'],
            ['#0891b2', '#06b6d4'],
            ['#d97706', '#f59e0b'],
            ['#4f46e5', '#6366f1'],
        ];
        $idx = abs(crc32((string) $this->slug)) % count($palettes);
        return $palettes[$idx];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function moderator()
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    public function moderationLogs()
    {
        return $this->hasMany(ModerationLog::class);
    }

    public function downloads()
    {
        return $this->hasMany(Download::class);
    }

    public function scopeApproved($q)
    {
        return $q->where('status', 'approved');
    }

    public function scopePending($q)
    {
        return $q->where('status', 'pending');
    }

    public function scopeSearch($q, ?string $term)
    {
        if (! $term) {
            return $q;
        }
        return $q->where(fn ($w) => $w
            ->where('name', 'like', "%{$term}%")
            ->orWhere('description', 'like', "%{$term}%")
            ->orWhere('slug', 'like', "%{$term}%"));
    }

    public function scopeCategory($q, ?string $cat)
    {
        return $cat && in_array($cat, ['apk', 'exe', 'zip', 'other'], true)
            ? $q->where('category', $cat)
            : $q;
    }
}

