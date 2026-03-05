<?php

use Illuminate\Support\Facades\Broadcast;
use Modules\Conversations\Models\Conversation;

// Rule: "Can User X listen to Conversation Y?"
Broadcast::channel('conversation.{conversationId}', function ($user, $conversationId) {
    // 1. Find the conversation
    $conversation = Conversation::find($conversationId);
    
    if (!$conversation) return false;

    // 2. Check Workspace Match
    // The user must belong to the same workspace as the conversation
    return $user->workspace_id === $conversation->workspace_id;
});