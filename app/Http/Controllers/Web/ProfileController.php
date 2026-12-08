<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\UpdateNotificationPreferencesRequest;
use App\Http\Requests\Web\UpdatePasswordRequest;
use App\Http\Requests\Web\UpdateProfileCompanyRequest;
use App\Http\Requests\Web\UpdateProfileRequest;
use App\Services\CompanyService;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        protected UserService $users,
        protected CompanyService $companies,
    ) {}

    public function edit(Request $request): View
    {
        $user = $this->users->getUserDetails($request->user());

        return view('profile.edit', [
            'user' => $user,
            'company' => $user->isEmployer() ? $this->companies->findCompanyForUser($user) : null,
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $emailChanged = $request->user()->email !== $request->validated('email');

        $this->users->updateProfile($request->user(), $request->validated());

        return redirect()->route('profile.edit')->with(
            'success',
            $emailChanged ? __('profile.saved_email_check') : __('profile.saved'),
        );
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $this->users->changePassword($request->user(), $request->validated('password'));

        return redirect()->route('profile.edit')->with('success', __('profile.password_saved'));
    }

    public function updateNotifications(UpdateNotificationPreferencesRequest $request): RedirectResponse
    {
        $this->users->updateNotificationPreferences(
            $request->user(),
            $request->boolean('email_notifications_enabled'),
        );

        return redirect()->route('profile.edit')->with('success', __('profile.notifications_saved'));
    }

    public function updateCompany(UpdateProfileCompanyRequest $request): RedirectResponse
    {
        $company = $this->companies->findCompanyForUser($request->user());

        if ($company) {
            $this->authorize('update', $company);
            $this->companies->updateCompanyDetails($company, $request->validated('company'));
        } else {
            $this->companies->createForUser($request->user(), $request->validated('company'));
        }

        return redirect()->route('profile.edit')->with('success', __('profile.company_saved'));
    }
}
