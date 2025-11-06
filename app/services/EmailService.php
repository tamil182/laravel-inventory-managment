<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use App\Mail\AdminReportMail;

class EmailService
{
    public function sendReport($toEmail, $subject, $data, $attachment = null)
    {
        try {
            $mail = new AdminReportMail($subject, $data, $attachment);
            Mail::to($toEmail)->send($mail);
            
            return ['success' => true, 'message' => 'Email sent successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to send email: ' . $e->getMessage()];
        }
    }

    public function sendBulkReport($emails, $subject, $data, $attachment = null)
    {
        try {
            $mail = new AdminReportMail($subject, $data, $attachment);
            
            foreach ($emails as $email) {
                Mail::to($email)->send($mail);
            }
            
            return ['success' => true, 'message' => 'Bulk email sent successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to send bulk email: ' . $e->getMessage()];
        }
    }
}