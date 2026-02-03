<?php

declare(strict_types=1);

namespace Bamilawal\AttendanceModule\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $table = 'attendance_records';

    protected $fillable = [
        'attendable_id',
        'attendable_type',
        'class_id',
        'subject_id',
        'session_id',
        'term_id',
        'date',
        'status',
        'period',
        'marked_by',
        'remarks',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    /* -----------------------------------------------------------------
     |  Relationships
     | -----------------------------------------------------------------
     */

    /**
     * Student / Staff (polymorphic)
     */
    public function attendable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Class / Arm
     */
    public function class(): BelongsTo
    {
        return $this->belongsTo(
            config('attendance-module.models.class')
        );
    }

    /**
     * Subject (nullable)
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(
            config('attendance.models.subject')
        );
    }

    /**
     * Academic session
     */
    public function session(): BelongsTo
    {
        return $this->belongsTo(
            config('attendance.models.session')
        );
    }

    /**
     * Term
     */
    public function term(): BelongsTo
    {
        return $this->belongsTo(
            config('attendance.models.term')
        );
    }

    /**
     * User who marked attendance
     */
    public function marker(): BelongsTo
    {
        return $this->belongsTo(
            config('attendance.models.user'),
            'marked_by'
        );
    }

    /* -----------------------------------------------------------------
     |  Query Scopes
     | -----------------------------------------------------------------
     */

    public function scopeForDate(Builder $query, $date): Builder
    {
        return $query->whereDate('date', $date);
    }

    public function scopeForSession(Builder $query, int $sessionId): Builder
    {
        return $query->where('session_id', $sessionId);
    }

    public function scopeForTerm(Builder $query, int $termId): Builder
    {
        return $query->where('term_id', $termId);
    }

    public function scopeForClass(Builder $query, int $classId): Builder
    {
        return $query->where('class_id', $classId);
    }

    public function scopeForSubject(Builder $query, int $subjectId): Builder
    {
        return $query->where('subject_id', $subjectId);
    }

    public function scopePresent(Builder $query): Builder
    {
        return $query->where('status', 'present');
    }

    public function scopeAbsent(Builder $query): Builder
    {
        return $query->where('status', 'absent');
    }

    /* -----------------------------------------------------------------
     |  Helpers / Computed Attributes
     | -----------------------------------------------------------------
     */

    public function isPresent(): bool
    {
        return $this->status === 'present';
    }

    public function isAbsent(): bool
    {
        return $this->status === 'absent';
    }

    public function isLate(): bool
    {
        return $this->status === 'late';
    }

    public function isExcused(): bool
    {
        return $this->status === 'excused';
    }

    public function isMorning(): bool
    {
        return $this->period === 'morning';
    }

    public function isAfternoon(): bool
    {
        return $this->period === 'afternoon';
    }


    /* -----------------------------------------------------------------
     |  Static Helpers (Reports)
     | -----------------------------------------------------------------
     */

    public static function attendancePercentage(
        int $attendableId,
        string $attendableType,
        int $sessionId,
        ?int $termId = null
    ): float {
        $query = static::query()
            ->where('attendable_id', $attendableId)
            ->where('attendable_type', $attendableType)
            ->where('session_id', $sessionId);

        if ($termId) {
            $query->where('term_id', $termId);
        }

        $total = $query->count();

        if ($total === 0) {
            return 0.0;
        }

        $present = (clone $query)->present()->count();

        return round(($present / $total) * 100, 2);
    }
}
