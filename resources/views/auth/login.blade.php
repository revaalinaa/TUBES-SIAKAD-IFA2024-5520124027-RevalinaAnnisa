<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIKAD</title>
    <!-- Pastikan Tailwind dimuat -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-pink-50 antialiased">

    <div class="min-h-screen flex items-center justify-center p-4 sm:p-6">
        
        <!-- Kartu Login Utama -->
        <div class="bg-white shadow-2xl rounded-2xl p-8 sm:p-12 w-full max-w-md">
            
            <h1 class="text-4xl sm:text-5xl font-bold text-pink-600 text-center">
                SIKAD
            </h1>
            
            <p class="text-center text-sm text-gray-400 mb-6 mt-1">
                Sistem Informasi Akademik
            </p>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label mountaineer for="email" :value="__('Email')" />
                    <x-text-input
                        id="email"
                        class="block mt-1 w-full rounded-xl border-pink-200 focus:border-pink-400 focus:ring-pink-400"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input
                        id="password"
                        class="block mt-1 w-full rounded-xl border-pink-200 focus:border-pink-400 focus:ring-pink-400"
                        type="password"
                        name="password"
                        required />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="mt-4">
                    <label class="flex items-center">
                        <input 
                            type="checkbox"
                            name="remember"
                            class="rounded border-gray-300 text-pink-500 focus:ring-pink-400">
                        <span class="ml-2 text-sm text-gray-600">
                            Remember me
                        </span>
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="mt-6">
                    <x-primary-button class="w-full justify-center bg-pink-400 hover:bg-pink-500 active:bg-pink-600 rounded-xl py-3 text-white">
                        Login
                    </x-primary-button>
                </div>
            </form>

        </div>
    </div>

</body>
</html>