<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Mail\ContactFormSubmitted;
use App\Mail\ContactReplyMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::query();
        
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
        }
        
        $contacts = $query->latest()->paginate(10)->appends($request->query());
        return view('admin.contacts.index', compact('contacts'));
    }

    public function show(Contact $contact)
    {
        $contact->update(['is_read' => true]);
        return view('admin.contacts.show', compact('contact'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'service' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'whatsapp' => 'required|string|max:20',
            'message' => 'required|string|max:1000',
        ]);

        $contact = Contact::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'service' => $validated['service'],
            'mobile' => $validated['whatsapp'],
            'message' => $validated['message'],
        ]);

        // Email system disabled for faster response

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your message! We will get back to you soon.'
        ]);
    }

    public function markAsRead(Contact $contact)
    {
        $contact->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    public function reply(Request $request, Contact $contact)
    {
        $request->validate([
            'reply_message' => 'required|string|max:2000'
        ]);

        try {
            Mail::to($contact->email)
                ->send(new ContactReplyMail($contact, $request->reply_message));
            
            $contact->update(['is_read' => true]);
            
            return redirect()->back()->with('success', 'Reply sent successfully!');
        } catch (\Exception $e) {
            \Log::error('Failed to send reply email: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to send reply. Please try again.');
        }
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Contact deleted successfully.');
    }
}