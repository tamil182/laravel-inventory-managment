<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // Show the contact form
    public function show()
    {
        $users = [];
        if (session('role') === 'admin') {
            // Get all users for admin to message
            $users = User::all();
        }
        return view('invent.contact', compact('users'));
    }

    // Handle contact form submission with proper role-based routing
    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $senderRole = session('role') ?? 'user';
        
        // FIXED: Proper role-based routing
        $recipientRole = 'manager'; // Default for users
        
        if ($senderRole === 'user') {
            $recipientRole = 'manager'; // User → Manager
        } elseif ($senderRole === 'manager') {
            $recipientRole = 'admin';   // Manager → Admin
        } elseif ($senderRole === 'admin') {
            $recipientRole = 'user';    // Admin → User (for direct messaging)
        }

        // Create contact record with proper visibility
        Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'sender_role' => $senderRole,
            'recipient_role' => $recipientRole,
            'visible_to' => $recipientRole, // Message is visible to recipient only
            'seen' => false
        ]);

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }

    // Admin send message directly to user (separate from the chain)
    public function sendToUser(Request $request)
    {
        if (session('role') !== 'admin') {
            return back()->with('error', 'Unauthorized action.');
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        $user = User::findOrFail($request->user_id);

        // Create contact record for admin to user direct message
        Contact::create([
            'name' => 'System Admin',
            'email' => 'admin@inventorysystem.com',
            'subject' => $request->subject,
            'message' => $request->message,
            'sender_role' => 'admin',
            'recipient_role' => 'user',
            'user_id' => $user->id,
            'visible_to' => 'user', // Only visible to the specific user
            'seen' => false
        ]);

        return back()->with('success', 'Message sent to user successfully!');
    }

    // Manager view (ONLY messages from users)
    public function managerMessages()
    {
        $messages = Contact::where('visible_to', 'manager')
                          ->where('recipient_role', 'manager')
                          ->latest()
                          ->get();
        return view('manager.contact_messages', compact('messages'));
    }

    // Manager forwards message to admin
    public function forwardToAdmin($id)
    {
        $message = Contact::findOrFail($id);
        
        // Create a new message when manager forwards to admin
        Contact::create([
            'name' => $message->name,
            'email' => $message->email,
            'subject' => 'FWD: ' . $message->subject,
            'message' => "Original from User:\n\n" . $message->message . "\n\n--- Forwarded by Manager ---",
            'sender_role' => 'manager',
            'recipient_role' => 'admin',
            'visible_to' => 'admin', // Now visible to admin
            'seen' => false
        ]);

        return redirect()->back()->with('success', 'Message forwarded to admin successfully.');
    }

    // Admin view (ONLY messages from managers and forwarded messages)
    public function adminMessages()
    {
        $messages = Contact::where('visible_to', 'admin')
                          ->where(function($query) {
                              $query->where('sender_role', 'manager')
                                    ->orWhere('recipient_role', 'admin');
                          })
                          ->latest()
                          ->paginate(10);
        return view('admin.contact_messages', compact('messages'));
    }

    // View single message
    public function viewMessage($id)
    {
        $message = Contact::find($id);

        if (!$message) {
            return redirect()->route('admin.contact.messages')->with('error', 'Message not found.');
        }

        // Check if current user should see this message
        $userRole = session('role');
        if ($message->visible_to !== $userRole && $message->recipient_role !== $userRole) {
            return redirect()->back()->with('error', 'You are not authorized to view this message.');
        }

        // Mark as seen
        if (!$message->seen) {
            $message->update(['seen' => true]);
        }

        return view('admin.contact_message_view', compact('message'));
    }

    // Delete message
    public function deleteMessage($id)
    {
        $message = Contact::findOrFail($id);
        
        // Check if user can delete this message
        $userRole = session('role');
        if ($message->visible_to !== $userRole && $message->recipient_role !== $userRole) {
            return redirect()->back()->with('error', 'You are not authorized to delete this message.');
        }
        
        $message->delete();

        return redirect()->back()->with('success', 'Message deleted successfully.');
    }

    // Mark message as read
    public function markAsRead($id)
    {
        $message = Contact::findOrFail($id);
        $message->update(['seen' => true]);
        
        return response()->json(['success' => true]);
    }

    // Get messages for current user role (for dashboard)
    public function getMessagesForRole()
    {
        $userRole = session('role');
        $messages = Contact::where('visible_to', $userRole)
                          ->orWhere('recipient_role', $userRole)
                          ->where('seen', false)
                          ->count();
        
        return $messages;
    }
}