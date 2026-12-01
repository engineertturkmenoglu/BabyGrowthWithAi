<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <div class="mb-7">
        <div class="mb-5 flex items-center justify-between gap-3">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.06] px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-violet-100">
                <span class="h-1.5 w-1.5 rounded-full bg-cyan-300 shadow-[0_0_16px_rgba(103,232,249,0.9)]"></span>
                {{ __('messages.login_kicker') }}
            </span>
            <span class="rounded-full bg-emerald-400/10 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-200 ring-1 ring-emerald-300/15">
                Secure
            </span>
        </div>
        <h2 class="text-3xl font-black tracking-[-0.04em] text-white">{{ __('messages.login_heading') }}</h2>
        <p class="mt-3 text-sm leading-7 text-slate-300/80">
            {{ __('messages.login_subtext') }}
        </p>
    </div>

    <!-- Demo account -->
    <div class="mb-6 rounded-2xl border border-cyan-300/20 bg-cyan-300/[0.06] p-4">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-cyan-200">Demo hesap</p>
                <p class="mt-2 text-sm text-slate-200">
                    E-posta: <span class="select-all font-mono font-semibold text-white">ayse@demo.com</span><br>
                    Şifre: <span class="select-all font-mono font-semibold text-white">demo123</span>
                </p>
                <p class="mt-1 text-xs text-slate-400">İki bebek, büyüme, uyku, beslenme ve aşı kayıtlarıyla dolu örnek hesap.</p>
            </div>
            <button type="button"
                    x-on:click="$wire.form.email = 'ayse@demo.com'; $wire.form.password = 'demo123'"
                    class="shrink-0 rounded-xl bg-white/10 px-3 py-2 text-xs font-bold text-white ring-1 ring-white/15 transition hover:bg-white/20">
                Bilgileri doldur
            </button>
        </div>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login" class="space-y-5">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-xs font-bold uppercase tracking-[0.12em] text-slate-300" />
            <x-text-input wire:model="form.email" id="email" class="mt-2 block w-full" type="email" name="email" placeholder="you@example.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-xs font-bold uppercase tracking-[0.12em] text-slate-300" />

            <x-text-input wire:model="form.password" id="password" class="mt-2 block w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block">
            <label for="remember" class="inline-flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-slate-300 text-violet-600 shadow-sm focus:ring-violet-500" name="remember">
                <span class="ms-2 text-sm font-medium text-slate-300/80">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex flex-col-reverse gap-4 pt-2 sm:flex-row sm:items-center sm:justify-between">
            @if (Route::has('password.request'))
                <a class="text-center text-sm font-bold text-violet-200/90 transition hover:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2 focus:ring-offset-slate-950" href="{{ route('password.request') }}" wire:navigate>
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="w-full justify-center sm:min-w-[8rem] sm:w-auto">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-xs leading-6 text-slate-300/70">
            {{ __('messages.login_info_box') }}
        </div>
    </form>
</div>
