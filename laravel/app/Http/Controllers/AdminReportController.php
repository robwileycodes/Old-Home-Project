<?php

namespace App\Http\Controllers;

use App\Models\PatientLog;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    private function authorizeAdminOrSupervisor(Request $request): void
    {
        $role = $request->user()?->role;

        if (! in_array($role, ['admin', 'supervisor'], true)) {
            abort(403, 'Unauthorized');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeAdminOrSupervisor($request);

        $missedLogs = PatientLog::where('medicine_taken', false)
            ->orWhere('meal_completed', false)
            ->get();

        return view(
            'admin-report',
            compact('missedLogs')
        );
    }
}