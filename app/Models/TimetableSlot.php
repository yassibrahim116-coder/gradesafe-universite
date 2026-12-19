<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimetableSlot extends Model
{
    use Audited;

    protected $fillable = ['matiere_id', 'day', 'start_time', 'end_time', 'room', 'type'];

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class);
    }

    public function auditLabel(): string
    {
        return 'Créneau '.config('university.days.'.$this->day).' '.substr((string) $this->start_time, 0, 5).' '.$this->room;
    }

    public function timeRange(): string
    {
        return substr((string) $this->start_time, 0, 5).' – '.substr((string) $this->end_time, 0, 5);
    }
}
