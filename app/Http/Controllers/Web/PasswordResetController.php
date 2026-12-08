<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Services\PasswordResetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function __construct(protected PasswordResetService $passwords) {}

    public function showForgotPasswordForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(ForgotPasswordRequest $request): RedirectResponse
    {
        $status = $this->passwords->sendResetLink($request->validated('email'));

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => trans('passwords.throttled')]);
        }

        // Unknown emails get the same response to avoid account enumeration.
        return back()->with('status', trans('passwords.sent'));
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request): RedirectResponse
    {
        $status = $this->passwords->reset($request->validated());

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('success', trans('passwords.reset'));
        }

        $message = in_array($status, [Password::INVALID_TOKEN, Password::INVALID_USER], true)
            ? trans('passwords.token')
            : trans('passwords.'.$status);

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $message]);
    }
}
