<?php

namespace Modules\Directory\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Directory\Services\DirectoryService;
use Illuminate\Support\Facades\Auth;

class DirectoryController extends Controller
{
    public function __construct(private DirectoryService $directoryService) {}

    public function index(Request $request)
    {
        $data = $this->directoryService->getPublicDirectory($request->all());

        return response()->json([
            'status' => 'success',
            'data'   => $data
        ]);
    }

    public function show(Request $request, $identifier)
    {
        // Auth::guard('sanctum')->check() returns true if the user passed a valid Bearer token, false if they are a public guest.
        $isAuthenticated = Auth::guard('sanctum')->check();

        $data = $this->directoryService->getProfileDetails($identifier, $isAuthenticated);

        return response()->json([
            'status' => 'success',
            'data'   => $data
        ]);
    }

    public function myProfile(Request $request)
    {
        $profile = \Modules\Directory\Models\DirectoryProfile::firstOrCreate(
            ['user_id' => $request->user()->id],
            [
                'farm_name' => $request->user()->name . ' Farms',
                'category' => 'Organic Farmer',
                'state' => 'FCT Abuja',
                'certification_status' => 'in_conversion'
            ]
        );
        return response()->json(['status' => 'success', 'data' => $profile]);
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'farm_name' => 'required|string|max:255',
            'state' => 'required|string',
            'bio' => 'nullable|string',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string',
        ]);

        $profile = \Modules\Directory\Models\DirectoryProfile::where('user_id', $request->user()->id)->first();
        $profile->update($validated);

        return response()->json(['status' => 'success', 'message' => 'Profile updated!', 'data' => $profile]);
    }
}