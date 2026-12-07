<header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-md dark:border-slate-800 dark:bg-slate-900/90" data-mobile-nav>
    @php($activeVacancy = request()->route('vacancy'))
    <nav class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:h-[72px] sm:px-6 lg:gap-6">
        <a href="{{ route('home') }}" class="shrink-0 text-xl font-bold tracking-tight text-blue-600 sm:text-2xl">
            JobFinder
        </a>

        <div class="hidden items-center gap-1 xl:flex" aria-label="{{ __('messages.navigation') }}">
            <x-nav-link :href="route('vacancies.index')" :active="request()->routeIs('vacancies.*') && ! ($activeVacancy?->isInternship())">{{ __('vacancies.nav') }}</x-nav-link>
            <x-nav-link :href="route('internships.index')" :active="request()->routeIs('internships.*') || $activeVacancy?->isInternship()">{{ __('vacancies.internships_nav') }}</x-nav-link>
            <x-nav-link :href="route('companies.index')" :active="request()->routeIs('companies.*')">{{ __('companies.nav') }}</x-nav-link>
            <x-nav-link :href="route('employers.index')" :active="request()->routeIs('employers.*')">{{ __('employers.nav') }}</x-nav-link>
            @auth('api')
                @if (auth('api')->user()->isEmployer())
                    <x-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')">{{ __('students.nav') }}</x-nav-link>
                @endif
            @endauth
        </div>

        <div class="ml-auto hidden items-center gap-1.5 xl:flex">
            @auth('api')
                @php($currentUser = auth('api')->user())
                <a href="{{ $currentUser->isApplicant() ? route('resumes.create') : route('employer.vacancies.create') }}"
                   class="inline-flex h-10 shrink-0 items-center gap-2 whitespace-nowrap rounded-xl bg-blue-600 px-4 text-sm font-semibold text-white shadow-sm shadow-blue-600/20 transition hover:bg-blue-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
                    </svg>
                    {{ $currentUser->isApplicant() ? __('resumes.create_action') : __('vacancies.publish_action') }}
                </a>

                <span class="mx-1 h-6 w-px bg-slate-200" aria-hidden="true"></span>

                <x-chat-link :unread-count="$unreadMessagesCount ?? 0" />
                <x-notification-bell :unread-count="$unreadNotificationsCount ?? 0" />
                <x-language-switcher />
                <x-theme-toggle />
                <x-user-menu />
            @else
                <x-language-switcher />
                <x-theme-toggle />
                <a href="{{ route('login') }}"
                   class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">
                    {{ __('auth.login') }}
                </a>
                <a href="{{ route('register') }}"
                   class="inline-flex h-10 items-center rounded-xl bg-blue-600 px-4 text-sm font-semibold text-white shadow-sm shadow-blue-600/20 transition hover:bg-blue-700">
                    {{ __('auth.register') }}
                </a>
            @endauth
        </div>

        <div class="ml-auto flex items-center gap-1.5 xl:hidden">
            <x-chat-link :unread-count="$unreadMessagesCount ?? 0" />
            <x-notification-bell :unread-count="$unreadNotificationsCount ?? 0" />
            <button type="button" data-mobile-nav-toggle aria-controls="mobile-navigation" aria-expanded="false"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-100">
                <span class="sr-only">{{ __('messages.menu') }}</span>
                <svg data-menu-open-icon class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
                <svg data-menu-close-icon class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>
    </nav>

    <div id="mobile-navigation" data-mobile-nav-menu class="hidden border-t border-slate-200 bg-white xl:hidden">
        <div class="mx-auto max-w-7xl px-4 pb-6 pt-4 sm:px-6">
            @auth('api')
                @php($mobileUser = auth('api')->user())
                <div class="flex items-center gap-3 rounded-2xl bg-slate-50 p-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 text-base font-bold text-white">
                        {{ mb_strtoupper(mb_substr($mobileUser->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-slate-950">{{ $mobileUser->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $mobileUser->email }}</p>
                    </div>
                    <span class="ml-auto rounded-full bg-white px-2.5 py-1 text-[11px] font-semibold text-blue-600">{{ $mobileUser->role->label() }}</span>
                </div>
            @endauth

            <nav class="mt-4 grid gap-1" aria-label="{{ __('messages.navigation') }}">
                @php($mobileNavClass = fn (bool $active) => $active ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50')
                <a href="{{ route('vacancies.index') }}"
                   @if (request()->routeIs('vacancies.*') && ! ($activeVacancy?->isInternship())) aria-current="page" @endif
                   class="rounded-xl px-3 py-3 text-sm font-medium {{ $mobileNavClass(request()->routeIs('vacancies.*') && ! ($activeVacancy?->isInternship())) }}">{{ __('vacancies.nav') }}</a>
                <a href="{{ route('internships.index') }}"
                   @if (request()->routeIs('internships.*') || $activeVacancy?->isInternship()) aria-current="page" @endif
                   class="rounded-xl px-3 py-3 text-sm font-medium {{ $mobileNavClass(request()->routeIs('internships.*') || $activeVacancy?->isInternship()) }}">{{ __('vacancies.internships_nav') }}</a>
                <a href="{{ route('companies.index') }}"
                   @if (request()->routeIs('companies.*')) aria-current="page" @endif
                   class="rounded-xl px-3 py-3 text-sm font-medium {{ $mobileNavClass(request()->routeIs('companies.*')) }}">{{ __('companies.nav') }}</a>
                @auth('api')
                    @if (auth('api')->user()->isEmployer())
                        <a href="{{ route('students.index') }}"
                           @if (request()->routeIs('students.*')) aria-current="page" @endif
                           class="rounded-xl px-3 py-3 text-sm font-medium {{ $mobileNavClass(request()->routeIs('students.*')) }}">{{ __('students.nav') }}</a>
                    @endif
                @endauth
                <a href="{{ route('employers.index') }}"
                   @if (request()->routeIs('employers.*')) aria-current="page" @endif
                   class="rounded-xl px-3 py-3 text-sm font-medium {{ $mobileNavClass(request()->routeIs('employers.*')) }}">{{ __('employers.nav') }}</a>
            </nav>

            @auth('api')
                <div class="mt-4 border-t border-slate-100 pt-4">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">{{ __('messages.account') }}</p>
                    <div class="mt-1 grid gap-1">
                        <a href="{{ route('dashboard') }}" class="rounded-xl px-3 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">{{ __('auth.account') }}</a>
                        <a href="{{ route('profile.edit') }}" class="rounded-xl px-3 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">{{ __('profile.title') }}</a>
                        @if ($mobileUser->isApplicant())
                            <a href="{{ route('favorites.index') }}" class="rounded-xl px-3 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">{{ __('favorites.nav') }}</a>
                            <a href="{{ route('applicant.dashboard') }}#applications" class="rounded-xl px-3 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">{{ __('applications.mine') }}</a>
                        @else
                            <a href="{{ route('employer.applications.index') }}" class="rounded-xl px-3 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">{{ __('chat.employer_open') }}</a>
                            <a href="{{ route('students.index') }}" class="rounded-xl px-3 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">{{ __('students.nav') }}</a>
                        @endif
                    </div>
                </div>

                <a href="{{ $mobileUser->isApplicant() ? route('resumes.create') : route('employer.vacancies.create') }}"
                   class="mt-4 flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
                    </svg>
                    {{ $mobileUser->isApplicant() ? __('resumes.create_action') : __('vacancies.publish_action') }}
                </a>
            @endauth

            <div class="mt-4 flex items-center justify-between gap-4 border-t border-slate-100 pt-4">
                <span class="text-sm font-medium text-slate-500">{{ __('messages.language') }}</span>
                <div class="flex items-center rounded-lg border border-slate-200 p-0.5">
                    @foreach (['ru', 'kk', 'en'] as $locale)
                        <form method="POST" action="{{ route('locale.switch', ['locale' => $locale]) }}">
                            @csrf
                            <button type="submit" title="{{ __('messages.languages.' . $locale) }}"
                                    class="min-h-10 min-w-10 rounded-md px-2 py-1 text-xs font-semibold uppercase {{ app()->getLocale() === $locale ? 'bg-blue-600 text-white' : 'text-slate-500 hover:bg-slate-100' }}"
                                    @if (app()->getLocale() === $locale) aria-current="true" @endif>{{ $locale }}</button>
                        </form>
                    @endforeach
                </div>
            </div>

            <div class="mt-3 flex items-center justify-between gap-4">
                <span class="text-sm font-medium text-slate-500">{{ __('theme.toggle') }}</span>
                <x-theme-toggle />
            </div>

            <div class="mt-4 border-t border-slate-100 pt-4">
                @auth('api')
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="min-h-11 w-full rounded-xl border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                            {{ __('auth.logout') }}
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('login') }}" class="flex min-h-11 items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            {{ __('auth.login') }}
                        </a>
                        <a href="{{ route('register') }}" class="flex min-h-11 items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-blue-700">
                            {{ __('auth.register') }}
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>
