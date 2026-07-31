@extends('layouts.app')

@section('seo_title', 'Login — Travel Ceylon')
@section('seo_description', 'Sign in to your Travel Ceylon account.')

@section('content')

<section class="min-h-screen flex items-center justify-center bg-dark-green py-20">
    <div class="w-full max-w-md px-6">

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-xl p-8">

            {{-- Logo / Header --}}
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold font-display text-dark-green">
                    Welcome Back
                </h1>
                <p class="text-gray-500 mt-2 font-sans text-sm">
                    Sign in to your Travel Ceylon account
                </p>
            </div>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="mb-4 text-sm font-medium text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Login Form --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-5">
                    <label for="email"
                        class="block mb-1 text-sm font-semibold text-dark-green font-sans">
                        Email Address
                    </label>
                    <input id="email" type="email" name="email"
                        value="{{ old('email') }}" required autofocus
                        class="w-full px-4 py-3 border rounded-xl font-sans text-sm
                               border-gray-300 focus:outline-none focus:ring-2
                               focus:ring-lime-green focus:border-lime-green
                               @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-5">
                    <label for="password"
                        class="block mb-1 text-sm font-semibold text-dark-green font-sans">
                        Password
                    </label>
                    <input id="password" type="password" name="password"
                        required autocomplete="current-password"
                        class="w-full px-4 py-3 border rounded-xl font-sans text-sm
                               border-gray-300 focus:outline-none focus:ring-2
                               focus:ring-lime-green focus:border-lime-green
                               @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me + Forgot Password --}}
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 font-sans text-sm text-gray-600">
                        <input type="checkbox" name="remember"
                            class="rounded border-gray-300 text-lime-green
                                   focus:ring-lime-green">
                        Remember me
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-sm font-semibold text-lime-green
                                   hover:underline font-sans">
                            Forgot password?
                        </a>
                    @endif
                </div>

                {{-- Submit Button --}}
                <button type="submit"
                    class="w-full py-3 px-6 font-sans font-bold text-white
                           rounded-full bg-gradient-to-r from-lime-green
                           to-forest-green-600 hover:from-lime-green-600
                           hover:to-forest-green-700 hover:scale-105
                           transition-all duration-300 shadow-lg">
                    Sign In
                </button>
            </form>

            {{-- Register Link --}}
            @if (Route::has('register'))
                <p class="mt-6 text-center font-sans text-sm text-gray-600">
                    Don't have an account?
                    <a href="{{ route('register') }}"
                        class="font-semibold text-lime-green hover:underline">
                        Register here
                    </a>
                </p>
            @endif

        </div>
    </div>
</section>

@endsection