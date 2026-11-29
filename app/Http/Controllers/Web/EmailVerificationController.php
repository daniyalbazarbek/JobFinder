<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\EmailVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationController extends Controller
{
    public function verify(Request $request, User $id, string $hash, EmailVerificationService $verification): RedirectResponse
    {
        abort_unless($verification->verify($id, $hash), 403);

        return redirect()->route($request->user('api') ? 'dashboard' : 'login')->with('success', __('release.verified'));
    }

    public function resend(Request $request, EmailVerificationService $verification): RedirectResponse
    {
        $verification->resend($request->user('api'));

        return back()->with('success', __('release.verification_sent'));
    }
}
