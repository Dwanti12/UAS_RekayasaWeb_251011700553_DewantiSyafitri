<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-pink-50 via-rose-50 to-white px-4">
        <div class="w-full max-w-md">
            <div class="text-center mb-6">
                <div class="mx-auto w-14 h-14 rounded-full bg-pink-600 flex items-center justify-center text-white text-2xl font-bold shadow-lg shadow-pink-300">S</div>
                <h1 class="mt-3 text-2xl font-bold text-slate-800">Seminar<span class="text-pink-600">Ku</span> 🌸</h1>
                <p class="text-sm text-slate-500">Masuk untuk lanjut ke dashboard kamu</p>
            </div>

            <div class="bg-white rounded-2xl border border-pink-100 shadow-sm p-6">
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div>
                        <x-input-label for="email" value="Email" class="text-slate-700" />
                        <x-text-input id="email" class="block mt-1 w-full rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="kamu@email.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="password" value="Password" class="text-slate-700" />
                        <x-text-input id="password" class="block mt-1 w-full rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="block mt-4">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded border-pink-300 text-pink-600 shadow-sm focus:ring-pink-500" name="remember">
                            <span class="ms-2 text-sm text-slate-600">Remember me</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        @if (Route::has('password.request'))
                            <a class="underline text-sm text-slate-500 hover:text-pink-600" href="{{ route('password.request') }}">Forgot your password?</a>
                        @endif
                        <x-primary-button class="bg-pink-600 hover:bg-pink-700 focus:bg-pink-700 active:bg-pink-700 focus:ring-pink-500 rounded-full px-6 py-2.5">LOG IN</x-primary-button>
                    </div>
                </form>

                <div class="mt-6 text-center text-sm text-slate-500">
                    Belum punya akun? <a href="{{ route('register') }}" class="text-pink-600 font-semibold hover:underline">Daftar dulu 🌷</a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>