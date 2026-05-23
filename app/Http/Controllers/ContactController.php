<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Mail\ContactResponseMail;
use App\Mail\AdminNotificationMail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Store contact form data
     */
    public function store(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string|max:5000',
        ], [
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please provide a valid email.',
            'message.required' => 'Message is required.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Create contact record
            $contact = Contact::create([
                'name_sfwr' => $request->name,
                'email_sfwr' => $request->email,
                'message_sfwr' => $request->message,
            ]);

            // Send thank you email to user
            $userEmail = trim($request->input('email'));
            if (!filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
                throw new \Exception('Invalid user email address.');
            }

            Mail::to($userEmail)->send(new ContactResponseMail(
                $request->name,
                $userEmail,
                $request->message
            ));

            // Send notification email to admin
            $adminEmail = trim(config('mail.admin_email', env('ADMIN_EMAIL')));
            if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                throw new \Exception('Admin email is not configured correctly.');
            }

            Mail::to($adminEmail)->send(new AdminNotificationMail(
                $request->name,
                $userEmail,
                $request->message
            ));

            return back()
                ->with('success', 'Thank you! Your message has been received. We will get back to you soon. A confirmation email has been sent to your address.');
        } catch (\Exception $e) {
            \Log::error('Contact form error: ' . $e->getMessage());
            return back()
                ->with('error', 'Failed to send message. Please try again.')
                ->withInput();
        }
    }
}
