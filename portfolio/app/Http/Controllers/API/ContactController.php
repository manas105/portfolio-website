<?php

namespace App\Http\Controllers\API;

use App\Models\ContactMessage;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessageRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormSubmitted;

class ContactController extends Controller
{
    /**
     * Store a newly created contact message in storage.
     */
    public function store(StoreContactMessageRequest $request): JsonResponse
    {
        $validated = $request->validated();
        
        // Add IP address and user agent
        $validated['ip_address'] = $request->ip();
        $validated['user_agent'] = $request->userAgent();
        
        $message = ContactMessage::create($validated);
        
        // Send email notification (only if admin email is configured)
        if (config('mail.admin_email')) {
            Mail::to(config('mail.admin_email'))->send(new ContactFormSubmitted($message));
        }
        
        return response()->json([
            'message' => 'Thank you for your message! I will get back to you soon.',
            'data' => $message
        ], 201);
    }
}
