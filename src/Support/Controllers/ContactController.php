<?php

namespace Modules\Support\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Support\Services\SupportService;
use Exception;

class ContactController extends Controller
{
    public function __construct(private SupportService $supportService) {}

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        try {
            // Hand off to the Service layer
            $this->supportService->processContactForm($validated);

            return response()->json([
                'status' => 'success',
                'message' => 'Message sent successfully.'
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send message. Please try again later.'
            ], 500);
        }
    }
}