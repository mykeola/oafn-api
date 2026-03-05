<?php

namespace Modules\Support\Services;

use Illuminate\Support\Facades\Mail;
use Modules\Support\Mail\ContactFormMessage;
use Modules\Support\Models\ContactMessage; 
use Exception;

class SupportService
{
    /**
     * Process the incoming contact form submission.
     */
    public function processContactForm(array $data): void
    {
        try {
            // 1. SAVE TO DATABASE FIRST
            ContactMessage::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'subject' => $data['subject'],
                'message' => $data['message'],
                'status' => 'unread',
            ]);
            
            // Send email to the official OAFN inbox
            Mail::to('organicagriculturefoundationof@gmail.com')
                ->send(new ContactFormMessage($data));
                
            // (Optional) In the future, you could also save $data to a SupportTicket model here
            
        } catch (Exception $e) {
            // Log the error internally, then throw it back to the controller
            \Log::error('Support Form Email Failed: ' . $e->getMessage());
            throw new Exception('Failed to send the message.');
        }
    }
}