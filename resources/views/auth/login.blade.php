<x-guest-layout>
    
    <div class="min-h-screen flex flex-col justify-center items-center bg-[#FFD5D5]">
        <div class="w-full sm:max-w-md px-4 py-8 bg-white shadow-lg rounded-2xl">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-[#4E56C0]">Welcome Back</h1>
                <p class="text-sm text-gray-600">Login to your account</p>
            </div>
            

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <label class="block font-semibold text-[#4E56C0] mb-1" for="email">Email</label>
                    <input id="email" class="block w-full rounded-md border border-[#4E56C0]/40 focus:border-[#4E56C0] focus:ring-[#4E56C0] text-gray-700 p-2" 
                           type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label class="block font-semibold text-[#4E56C0] mb-1" for="password">Password</label>
                    <input id="password" class="block w-full rounded-md border border-[#4E56C0]/40 focus:border-[#4E56C0] focus:ring-[#4E56C0] text-gray-700 p-2" 
                           type="password" name="password" required autocomplete="current-password">
                    @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between mb-4">
                    <label for="remember_me" class="flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-[#4E56C0] text-[#4E56C0] shadow-sm focus:ring-[#4E56C0]" name="remember">
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a class="text-sm text-[#4E56C0] hover:underline" href="{{ route('password.request') }}">
                            Forgot your password?
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <div class="mt-6">
                    <button type="submit" 
                        class="w-full py-2 bg-[#4E56C0] text-[#FFD5D5] font-semibold rounded-md hover:bg-[#3e46a8] transition">
                        Log In
                    </button>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <p class="text-xs text-gray-500 mt-6">&copy; {{ date('Y') }} Weasman Holdings. All rights reserved.</p>
    </div>
</x-guest-layout>
