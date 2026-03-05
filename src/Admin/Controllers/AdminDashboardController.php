<?php

namespace Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use Modules\Events\Models\Event;
use Modules\Support\Models\ContactMessage;
use Illuminate\Http\JsonResponse;

class AdminDashboardController extends Controller
{
    public function getStats(): JsonResponse
    {
        // 1. Count upcoming events (could be just total events or specifically upcoming)
        $totalEventsCount = Event::count();

        // 2. Count unread support messages
        $unreadMessagesCount = ContactMessage::where('status', 'unread')->count();

        // 3. Count members
        $totalMembersCount = \Modules\Membership\Models\MemberProfile::count(); 

        // 4. Fetch 5 most recent messages
        $recentMessages = ContactMessage::latest()->take(5)->get();

        return response()->json([
            'success' => true,
            'data' => [
                'totalMembers' => $totalMembersCount,
                'totalEvents' => $totalEventsCount,
                'unreadMessages' => $unreadMessagesCount,
                'recentMessages' => $recentMessages
            ]
        ]);
    }
}