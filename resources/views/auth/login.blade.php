<x-guest-layout>
  <div
    class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#FAF6EE] px-4 pb-6 pt-14 dark:bg-gray-950 sm:px-6 md:py-8 lg:px-8">
    {{-- Outer Decorative Corner Accents (desktop) --}}
    <svg class="pointer-events-none absolute left-0 top-0 hidden h-44 w-56 md:block" viewBox="0 0 220 180"
      preserveAspectRatio="none" fill="none" aria-hidden="true">
      <path d="M0 0H185C150 58 95 72 48 118C22 143 8 164 0 180V0Z" fill="#7A0B1B" />
      <path d="M185 0H214C174 68 110 86 58 134C32 158 14 172 0 180C18 142 54 108 102 74C144 44 168 22 185 0Z"
        fill="#FCD307" />
    </svg>

    <svg class="pointer-events-none absolute bottom-0 left-0 hidden h-44 w-64 md:block" viewBox="0 0 260 180"
      preserveAspectRatio="none" fill="none" aria-hidden="true">
      <path d="M0 32C65 48 142 96 196 180H0V32Z" fill="#FCD307" />
    </svg>

    {{-- Main Split Card --}}
    <div
      class="relative z-10 grid w-full max-w-5xl grid-cols-1 overflow-hidden rounded-[24px] bg-white shadow-[0_24px_60px_-15px_rgba(90,25,28,0.2)] dark:bg-gray-900 dark:ring-1 dark:ring-gray-800 sm:rounded-[28px] md:grid-cols-[46%_54%]">

      {{-- Left / Top Visual Banner --}}
      <div class="relative w-full overflow-hidden bg-[#2b1810] md:h-full md:min-h-[600px]">
        <img src="{{ asset('assets/images/login-coffee-banner-mobile.jpg') }}" alt="3 Nol Tiga Coffee"
          class="aspect-[806/605] w-full object-cover object-center md:hidden" />
        <img src="{{ asset('assets/images/login-coffee-banner-desktop.jpg') }}" alt="3 Nol Tiga Coffee"
          class="hidden h-full w-full object-cover object-center md:block" />
      </div>

      {{-- Right Login Form --}}
      <div class="relative flex flex-col justify-center overflow-hidden px-6 py-8 sm:px-12 sm:py-14 lg:px-14">
        {{-- Coffee Beans Watermark Top Right --}}
        <svg class="pointer-events-none absolute right-4 top-4 h-24 w-24 text-[#C49A84]/35 dark:text-amber-200/10"
          viewBox="0 0 120 120" fill="currentColor" aria-hidden="true">
          <g transform="translate(38 14) rotate(28)">
            <ellipse cx="14" cy="20" rx="11" ry="16" />
            <path d="M14 5C11 14 17 25 14 35" stroke="#FAF6EE" stroke-width="2" fill="none" />
          </g>
          <g transform="translate(76 28) rotate(36)">
            <ellipse cx="11" cy="15" rx="8" ry="12" />
            <path d="M11 4C9 11 13 19 11 26" stroke="#FAF6EE" stroke-width="1.8" fill="none" />
          </g>
          <g transform="translate(72 68) rotate(-18)">
            <ellipse cx="10" cy="14" rx="7.5" ry="11.5" />
            <path d="M10 3C8 10 12 18 10 25" stroke="#FAF6EE" stroke-width="1.8" fill="none" />
          </g>
        </svg>

        {{-- Bottom-Right Wave Accent --}}
        <svg class="pointer-events-none absolute bottom-0 right-0 h-20 w-56 sm:h-24 sm:w-64" viewBox="0 0 260 96"
          preserveAspectRatio="none" fill="none" aria-hidden="true">
          <path d="M35 96C98 86 168 38 260 0V96H35Z" fill="#FCD307" />
          <path d="M0 96C68 88 128 48 192 24C218 14 240 16 260 22V96H0Z" fill="#7A0B1B" opacity="0.95" />
          <path d="M115 96C162 72 208 26 260 0V46C222 52 174 82 144 96H115Z" fill="#FCD307" />
        </svg>

        <div class="relative z-10">
          <div class="mb-7">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-3xl">
              Selamat Datang!
            </h1>
            <div class="mt-2 h-1 w-14 rounded-full bg-[#FCD307]"></div>
            <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
              Silakan masuk untuk melanjutkan
            </p>
          </div>

          <x-validation-errors class="mb-4" />

          @session('status')
            <div class="mb-4 rounded-lg bg-emerald-50 px-3 py-2 text-sm font-medium text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
              {{ $value }}
            </div>
          @endsession

          <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <input type="hidden" id="device_token" name="device_token" value="">

            <div>
              <label for="email"
                class="mb-1.5 flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                <x-heroicon-o-envelope class="h-4 w-4 text-[#7A0B1B] dark:text-amber-400" />
                <span>{{ __('Email or Phone') }}</span>
              </label>
              <input id="email" type="text" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="username" placeholder="Masukkan email atau nomor telepon"
                class="block w-full rounded-xl border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#7A0B1B] focus:ring-[#7A0B1B] dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:placeholder-gray-500 dark:focus:border-amber-400 dark:focus:ring-amber-400" />
            </div>

            <div x-data="{ showPassword: false }">
              <label for="password"
                class="mb-1.5 flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                <x-heroicon-s-lock-closed class="h-4 w-4 text-[#7A0B1B] dark:text-amber-400" />
                <span>{{ __('Password') }}</span>
              </label>
              <div class="relative">
                <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required
                  autocomplete="current-password" placeholder="Masukkan kata sandi"
                  class="block w-full rounded-xl border-gray-200 bg-white py-2.5 pl-4 pr-11 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-[#7A0B1B] focus:ring-[#7A0B1B] dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:placeholder-gray-500 dark:focus:border-amber-400 dark:focus:ring-amber-400" />
                <button type="button" @click="showPassword = !showPassword"
                  class="absolute inset-y-0 right-0 flex items-center px-3.5 text-gray-500 transition hover:text-gray-700 focus:outline-none dark:text-gray-400 dark:hover:text-gray-200"
                  aria-label="Toggle password visibility">
                  <x-heroicon-o-eye x-show="!showPassword" class="h-5 w-5" />
                  <x-heroicon-o-eye-slash x-show="showPassword" style="display: none;" class="h-5 w-5" />
                </button>
              </div>
            </div>

            <div class="flex items-center justify-between gap-2 pt-0.5">
              <label for="remember_me" class="inline-flex cursor-pointer items-center">
                <input id="remember_me" type="checkbox" name="remember" checked
                  class="h-4 w-4 rounded border-gray-300 text-[#7A0B1B] shadow-sm focus:ring-[#7A0B1B] dark:border-gray-600 dark:bg-gray-800 dark:text-[#7A0B1B] dark:focus:ring-amber-400" />
                <span class="ms-2 text-sm text-gray-700 dark:text-gray-300">{{ __('Remember me') }}</span>
              </label>

              @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                  class="text-sm font-medium text-[#7A0B1B] underline decoration-[#7A0B1B]/60 underline-offset-2 transition hover:text-[#5C0814] dark:text-amber-400 dark:decoration-amber-400/60 dark:hover:text-amber-300">
                  {{ __('Forgot your password?') }}
                </a>
              @endif
            </div>

            <div class="pt-2">
              <button type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#7A0B1B] px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-[#7A0B1B]/25 transition hover:bg-[#5E0815] focus:outline-none focus:ring-2 focus:ring-[#7A0B1B] focus:ring-offset-2 active:bg-[#4A0610] dark:focus:ring-offset-gray-900">
                <x-heroicon-o-arrow-right-end-on-rectangle class="h-5 w-5" />
                <span>{{ __('Log in') }}</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  @pushOnce('scripts')
    <script>
      (function() {
        let token = localStorage.getItem('device_token');
        if (!token) {
          token = crypto.randomUUID();
          localStorage.setItem('device_token', token);
        }
        document.getElementById('device_token').value = token;
      })();
    </script>
  @endPushOnce
</x-guest-layout>
