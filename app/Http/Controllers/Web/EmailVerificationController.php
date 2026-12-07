<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\EmailVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    public function notice(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard')->with('success', __('release.email_already_verified'));
        }

        return view('auth.verify-email', ['user' => $user]);
    }

    public function verify(Request $request, User $id, string $hash, EmailVerificationService $verification): RedirectResponse
    {
        abort_unless($verification->verify($id, $hash), 403);

        return redirect()->route($request->user('api') ? 'dashboard' : 'login')->with('success', __('release.verified'));
    }

    public function resend(Request $request, EmailVerificationService $verification): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return back()->with('status', __('release.email_already_verified'));
        }

        $verification->resend($user);

        return back()->with('success', __('release.verification_sent'));
    }
}
