<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdminReportMail;

class AdminEmailController extends Controller
{
    public function showEmailForm()
    {
        return view('admin.email-composer');
    }

    public function sendEmail(Request $request)
    {
        $request->validate([
            'to_email' => 'required|email',
            'subject' => 'required|string',
            'message' => 'required|string',
            'attachment' => 'nullable|file|max:5120',
        ]);

        try {
            $data = [
                'body' => $request->message,
            ];

            $attachment = $request->hasFile('attachment')
                ? $request->file('attachment')->getRealPath()
                : null;

            Mail::to($request->to_email)->send(
                new AdminReportMail($request->subject, $data, $attachment)
            );

            return back()->with('success', 'Email sent successfully to ' . $request->to_email);
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send email: ' . $e->getMessage());
        }
    }
}
