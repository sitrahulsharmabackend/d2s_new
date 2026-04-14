<?php

namespace App\Models;

use App\Enums\RecipientType;
use App\Enums\SendMode;
use App\Enums\SendTiming;
use App\Enums\SendVia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'session_id',
        'title',
        'message',
        'template_id',
        'recipient_type',  // enum value
        'send_via',  // APP / SMS / WHATSAPP / ALL
        'mode',  // test / send
        'filters',  // class_ids, hostel_id, bus_id etc (JSON)
        'status',  // draft / queued / sent / failed
        'schedule_at',
    ];

    protected $casts = [
        'filters' => 'array',
        'schedule_at' => 'datetime',
    ];

    protected $appends = [
        'recipient_type_name',
        'send_via_name',
    ];

    /**
     * Accessor: human readable label for recipient_type
     */
    public function getRecipientTypeNameAttribute(): string
    {
        if (!$this->recipient_type) {
            return '';
        }

        try {
            $enum = RecipientType::from($this->recipient_type);
            return $enum->label();
        } catch (\Throwable $e) {
            return $this->recipient_type;  // fallback
        }
    }

    /**
     * Human-readable label for send_via
     */
    public function getSendViaNameAttribute(): string
    {
        if (!$this->send_via) {
            return '';
        }

        try {
            return SendVia::from($this->send_via)->label();
        } catch (\Throwable $e) {
            return $this->send_via;
        }
    }

    /* ================= Relations ================= */

    public function recipients(): HasMany
    {
        return $this->hasMany(NotificationRecipient::class);
    }

    /* ================= Helpers ================= */

    public function isTest(): bool
    {
        return $this->mode === 'test';
    }

    public function isScheduled(): bool
    {
        return !is_null($this->schedule_at);
    }

    public function markQueued(): void
    {
        $this->update(['status' => 'queued']);
    }

    public function markSent(): void
    {
        $this->update(['status' => 'sent']);
    }

    public function markFailed(): void
    {
        $this->update(['status' => 'failed']);
    }
}
