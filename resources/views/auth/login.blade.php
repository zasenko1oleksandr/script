<x-guest-layout>
    <div style="max-width: 440px; margin: 20px auto; background: #ffffff; border: 1px solid #dee2e6; border-radius: 10px; padding: 28px; box-shadow: 0 6px 18px rgba(13, 110, 253, 0.08); text-align: left;">
        <div style="text-align: center; margin-bottom: 22px;">
            <h2 style="margin: 0 0 6px; font-size: 24px; color: #1f2937;">{{ __('Log in') }}</h2>
            <p style="margin: 0; font-size: 14px; color: #6c757d;">Вхід до системи електронної бібліотеки</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div style="margin-bottom: 16px;">
                <x-input-label for="email" :value="__('Email')" style="font-weight: 600; color: #374151;" />
                <x-text-input id="email"
                              class="block mt-1 w-full"
                              style="border-color: #ced4da; border-radius: 6px; padding: 9px 12px;"
                              type="email"
                              name="email"
                              :value="old('email')"
                              required
                              autofocus
                              autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div style="margin-bottom: 16px;">
                <x-input-label for="password" :value="__('Password')" style="font-weight: 600; color: #374151;" />
                <x-text-input id="password"
                              class="block mt-1 w-full"
                              style="border-color: #ced4da; border-radius: 6px; padding: 9px 12px;"
                              type="password"
                              name="password"
                              required
                              autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div style="margin-bottom: 18px;">
                <label for="remember_me" style="display: inline-flex; align-items: center; cursor: pointer; font-size: 14px; color: #4b5563;">
                    <input id="remember_me"
                           type="checkbox"
                           style="border-radius: 4px; border-color: #adb5bd; color: #0d6efd;"
                           name="remember">
                    <span style="margin-left: 8px;">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       style="font-size: 13px; color: #0d6efd; text-decoration: none;">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <button type="submit"
                        style="background-color: #0d6efd; color: #ffffff; border: none; border-radius: 6px; padding: 9px 20px; font-weight: 600; font-size: 14px; cursor: pointer;">
                    {{ __('Log in') }}
                </button>
            </div>

            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid #eef0f2; text-align: center; font-size: 14px; color: #6c757d;">
                Немає облікового запису?
                <a href="{{ route('register') }}" style="color: #0d6efd; font-weight: 600; text-decoration: none;">
                    {{ __('Register') }}
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
