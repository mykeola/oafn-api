<?php

namespace Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use Modules\Auth\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AdminMemberController extends Controller
{
    public function index(): JsonResponse
    {
        // Fetch all members. 
        // We order by latest first.
        $members = User::orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $members
        ]);
    }

    public function toggleStatus(Request $request, $id): JsonResponse
    {
        $user = User::findOrFail($id);
        
        // Toggle the is_active status
        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'activated' : 'deactivated';

        return response()->json([
            'success' => true,
            'message' => "Member successfully {$status}.",
            'data' => $user
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $user = User::findOrFail($id);
        $user->delete(); // Or hard delete, depending on setup

        return response()->json([
            'success' => true,
            'message' => 'Member deleted successfully.'
        ]);
    }
}
