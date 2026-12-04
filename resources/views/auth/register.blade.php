<x-guest-layout>
    <div style="max-width: 460px; margin: 20px auto; background: #ffffff; border: 1px solid #dee2e6; border-radius: 10px; padding: 28px; box-shadow: 0 6px 18px rgba(13, 110, 253, 0.08); text-align: left;">
        <div style="text-align: center; margin-bottom: 22px;">
            <h2 style="margin: 0 0 6px; font-size: 24px; color: #1f2937;">{{ __('Register') }}</h2>
            <p style="margin: 0; font-size: 14px; color: #6c757d;">Створення облікового запису читача/користувача</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div style="margin-bottom: 16px;">
                <x-input-label for="name" :value="__('Name')" style="font-weight: 600; color: #374151;" />
                <x-text-input id="name"
                              class="block mt-1 w-full"
                              style="border-color: #ced4da; border-radius: 6px; padding: 9px 12px;"
                              type="text"
                              name="name"
                              :value="old('name')"
                              required
                              autofocus
                              autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div style="margin-bottom: 16px;">
                <x-input-label for="email" :value="__('Email')" style="font-weight: 600; color: #374151;" />
                <x-text-input id="email"
                              class="block mt-1 w-full"
                              style="border-color: #ced4da; border-radius: 6px; padding: 9px 12px;"
                              type="email"
                              name="email"
                              :value="old('email')"
                              required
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
                              autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div style="margin-bottom: 20px;">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" style="font-weight: 600; color: #374151;" />
                <x-text-input id="password_confirmation"
                              class="block mt-1 w-full"
                              style="border-color: #ced4da; border-radius: 6px; padding: 9px 12px;"
                              type="password"
                              name="password_confirmation"
                              required
                              autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                <a href="{{ route('login') }}"
                   style="font-size: 13px; color: #0d6efd; text-decoration: none;">
                    {{ __('Already registered?') }}
                </a>

                <button type="submit"
                        style="background-color: #0d6efd; color: #ffffff; border: none; border-radius: 6px; padding: 9px 20px; font-weight: 600; font-size: 14px; cursor: pointer;">
                    {{ __('Register') }}
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
