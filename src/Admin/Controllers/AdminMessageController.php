<?php

namespace Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use Modules\Support\Models\ContactMessage; // Assuming this is your Support model
use Illuminate\Http\JsonResponse;

class AdminMessageController extends Controller
{
    public function index(): JsonResponse
    {
        // Fetch all messages, newest first
        $messages = ContactMessage::orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    }

    public function markAsRead($id): JsonResponse
    {
        $message = ContactMessage::findOrFail($id);
        $message->status = 'read';
        $message->save();

        return response()->json([
            'success' => true,
            'message' => 'Message marked as read.',
            'data' => $message
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $message = ContactMessage::findOrFail($id);
        $message->delete();

        return response()->json([
            'success' => true,
            'message' => 'Message deleted successfully.'
        ]);
    }
}