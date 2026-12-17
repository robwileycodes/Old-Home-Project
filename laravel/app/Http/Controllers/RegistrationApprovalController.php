<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class RegistrationApprovalController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        if (!in_array($request->user()?->role, ['admin', 'supervisor'], true)) {
            abort(403, 'Unauthorized');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin($request);

        $pendingUsers = User::where('approval_status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('registration-approval', compact('pendingUsers'));
    }

    public function approve(Request $request, User $user)
    {
        $this->authorizeAdmin($request);

        $user->approval_status = 'approved';
        $user->save();

        return back()->with('status', "Approved {$user->email}.");
    }

    public function reject(Request $request, User $user)
    {
        $this->authorizeAdmin($request);

        $user->approval_status = 'rejected';
        $user->save();

        return back()->with('status', "Rejected {$user->email}.");
    }
}