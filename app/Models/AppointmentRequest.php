<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AppointmentRequest extends Model
{
    public const PENDING = 'pending';
    public const ACCEPTED = 'accepted';
    public const DECLINED = 'declined';

    protected $fillable = [
        'name', 'cin', 'email', 'phone', 'specialite_id', 'preferred_date',
        'status', 'rdv_id', 'handled_by', 'handled_at', 'decline_reason',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'handled_at' => 'datetime',
    ];

    public function specialite()
    {
        return $this->belongsTo(Specialites::class, 'specialite_id');
    }

    public function rdv()
    {
        return $this->belongsTo(Rdvs::class, 'rdv_id');
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::PENDING);
    }

    public function isPending(): bool
    {
        return $this->status === self::PENDING;
    }

    /** "Amina Benali" -> ['Amina', 'Benali']; the first word is the first name. */
    public function nameParts(): array
    {
        $parts = preg_split('/\s+/', trim($this->name), 2);

        return [$parts[0], $parts[1] ?? $parts[0]];
    }

    /**
     * Free slots with a doctor of the requested specialty, from the preferred
     * date (never earlier than tomorrow) over the following three weeks.
     */
    public function availableSlots()
    {
        $from = $this->preferred_date->copy()->max(now()->addDay()->startOfDay());

        return Schedule::with('medecin.user')
            ->whereHas('medecin', fn ($q) => $q->where('specialites_id', $this->specialite_id))
            ->where('status', 'available')
            ->whereDate('date', '>=', $from->toDateString())
            ->whereDate('date', '<=', $from->copy()->addWeeks(3)->toDateString())
            ->orderBy('date')
            ->orderBy('time')
            ->get();
    }
}
