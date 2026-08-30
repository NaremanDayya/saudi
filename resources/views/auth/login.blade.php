<x-guest-layout>
    <div class="glass-effect rounded-2xl shadow-2xl p-8">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-users text-white text-3xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-800 mb-2">مرحباً بك</h2>
            <p class="text-gray-600">نظام إدارة الموظفين والمهام</p>
        </div>

        @if (session('status'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-6">
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-envelope ml-2 text-blue-500"></i>
                    {{ __('app.email') }}
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-lock ml-2 text-blue-500"></i>
                    {{ __('app.password') }}
                </label>
                <input id="password" type="password" name="password" required
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <span class="mr-2 text-sm text-gray-700">{{ __('app.remember_me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-800">
                        {{ __('app.forgot_password') }}
                    </a>
                @endif
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white font-bold py-3 px-4 rounded-lg hover:from-blue-600 hover:to-purple-700 transition duration-300 shadow-lg">
                <i class="fas fa-sign-in-alt ml-2"></i>
                {{ __('app.login') }}
            </button>
        </form>

        @if (Route::has('register'))
            <div class="mt-6 text-center">
                <p class="text-gray-600 text-sm">
                    ليس لديك حساب؟
                    <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                        {{ __('app.register') }}
                    </a>
                </p>
            </div>
        @endif
    </div>

    <div class="text-center mt-6 text-white text-sm">
        <p>&copy; {{ date('Y') }} جميع الحقوق محفوظة</p>
    </div>
</x-guest-layout>
