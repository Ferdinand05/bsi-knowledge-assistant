<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Ai\Models\ConversationMessage;

#[Guarded([])]
class MessageSource extends Model
{
    protected function casts(): array
    {
        return [
            'similarity_score' => 'decimal:8',
            'rerank_score' => 'decimal:8',
            'metadata' => 'array',
        ];
    }

    public function chunk(): BelongsTo
    {
        return $this->belongsTo(DocumentChunk::class, 'document_chunk_id');
    }

    public function message(): BelongsTo
    {
        return $this->belongsTo(ConversationMessage::class, 'agent_conversation_message_id');
    }
}
