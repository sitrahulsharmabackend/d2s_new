<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationRecipient extends Model
{
    use HasFactory;

    protected $fillable = [
        'notification_id',
        'receiver_id',
        'receiver_type',   // App\Models\Student | App\Models\User
        'send_via',        // APP / SMS / WHATSAPP
        'firebase_token',
        'status',          // pending / sent / failed / read
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    /* ================= Relations ================= */

    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class);
    }

    public function receiver(): MorphTo
    {
        return $this->morphTo();
    }

    /* ================= Helpers ================= */

    public function markAsSent(): void
    {
        $this->update(['status' => 'sent']);
    }

    public function markAsFailed(): void
    {
        $this->update(['status' => 'failed']);
    }

    public function markAsRead(): void
    {
        $this->update([
            'status'  => 'read',
            'read_at' => now(),
        ]);
    }
}
