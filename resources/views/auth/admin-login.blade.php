<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-ivory text-espresso antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Administrator Sign In — {{ config('app.name', 'Real Estate Platform') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8 bg-ivory text-espresso">

    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <!-- Logo / Icon -->
        <div class="inline-flex w-14 h-14 rounded-2xl bg-gradient-to-tr from-espresso-dark to-terracotta-dark items-center justify-center text-sand shadow-lg shadow-espresso/20 mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-espresso-dark">
            Estate Management Portal
        </h1>
        <p class="mt-1.5 text-xs text-espresso/70">
            Secure single-agent operations and inventory management
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white border border-sand/80 py-8 px-6 shadow-xl shadow-espresso/5 rounded-2xl sm:px-10">

            <!-- Session Status / Flash Alert -->
            @if (session('status'))
                <div class="mb-5 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Validation Errors Summary -->
            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 shrink-0 text-rose-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <form class="space-y-5" method="POST" action="{{ route('admin.login') }}">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-espresso-dark mb-1.5">
                        Administrator Email
                    </label>
                    <div class="relative">
                        <input id="email" name="email" type="email" autocomplete="email" required
                               value="{{ old('email') }}"
                               class="w-full px-4 py-2.5 rounded-lg bg-ivory/50 border border-sand text-espresso-dark placeholder-espresso/45 text-sm focus:outline-hidden focus:ring-2 focus:ring-terracotta/25 focus:border-terracotta transition-colors"
                               placeholder="agent@example.com">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-espresso-dark mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               class="w-full px-4 py-2.5 rounded-lg bg-ivory/50 border border-sand text-espresso-dark placeholder-espresso/45 text-sm focus:outline-hidden focus:ring-2 focus:ring-terracotta/25 focus:border-terracotta transition-colors"
                               placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 cursor-pointer text-espresso/75 hover:text-espresso-dark">
                        <input id="remember" name="remember" type="checkbox"
                               class="rounded-sm border-sand bg-ivory text-terracotta focus:ring-terracotta h-4 w-4">
                        <span>Remember session on this device</span>
                    </label>
                </div>

                <div>
                    <button type="submit"
                            class="w-full flex justify-center items-center gap-2 py-3 px-4 border border-transparent rounded-lg text-sm font-bold text-white bg-terracotta hover:bg-terracotta-dark focus:outline-hidden focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-terracotta shadow-md shadow-terracotta/20 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        Sign In to Dashboard
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-sand/60 text-center">
                <p class="text-xs text-espresso/60 leading-relaxed">
                    Notice: Single-administrator access only. Public registration and client accounts are disabled.
                </p>
                <div class="mt-3">
                    <a href="{{ route('home') }}" class="text-xs text-terracotta-dark hover:text-terracotta font-semibold inline-flex items-center gap-1">
                        &larr; Return to Public Website
                    </a>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
