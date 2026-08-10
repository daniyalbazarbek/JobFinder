<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Web\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\View\View;

class AuthController extends Controller
{
    public const TOKEN_COOKIE = 'jwt_token';

    public function __construct(protected AuthService $authService) {}

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $tokenData = $this->authService->login($request->validated());

        if ($tokenData === null) {
            return back()
                ->withErrors(['email' => 'Неверный email или пароль.'])
                ->onlyInput('email');
        }

        return $this->authenticatedResponse($request, $tokenData);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $authData = $this->authService->register(
            $request->safe()->only(['name', 'email', 'password', 'role']),
            $request->validated('company_name'),
        );

        return $this->authenticatedResponse($request, $authData);
    }

    public function logout(): RedirectResponse
    {
        $this->authService->logout();

        return redirect()
            ->route('home')
            ->withCookie(Cookie::forget(self::TOKEN_COOKIE));
    }

    private function authenticatedResponse(Request $request, array $tokenData): RedirectResponse
    {
        $cookie = cookie(
            self::TOKEN_COOKIE,
            $tokenData['access_token'],
            $request->boolean('remember') ? (int) ceil($tokenData['expires_in'] / 60) : 0,
            '/',
            null,
            $request->isSecure(),
            true,
            false,
            'lax',
        );

        return redirect()->route('dashboard')->withCookie($cookie);
    }
}
