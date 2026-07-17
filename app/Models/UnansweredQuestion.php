<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Ai\Models\ConversationMessage;

#[Guarded([])]
class UnansweredQuestion extends Model
{
    protected function casts(): array
    {
        return [
            'highest_similarity_score' => 'decimal:8',
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function message(): BelongsTo
    {
        return $this->belongsTo(ConversationMessage::class, 'agent_conversation_message_id');
    }
}
