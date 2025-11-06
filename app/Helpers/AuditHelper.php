<?php
namespace App\Helpers;

use App\Models\AuditLog;

class AuditHelper {
    public static function log($action, $ip = null)
    {
        // Get the logged-in user ID from session
        $userId = session('loginId');

        // Skip logging if no user is logged in
        if (!$userId) {
            return;
        }
        AuditLog::create([
            'register_id'   => $userId,            // required for FK
            'action'    => $action,
            'ip_address'=> $ip ?? request()->ip(),
        ]);
    }
}
